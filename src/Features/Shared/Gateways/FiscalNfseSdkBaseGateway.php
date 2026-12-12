<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Gateways;

use Closure;
use Puzl\PzDto\Exceptions\PzDtoException;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzRequest\Contract\PzRequestInterface;
use Puzl\PzRequest\PzResponse;

/**
 * Base dos gateways: monta a requisição e traduz a resposta no DTO de retorno.
 *
 * O contrato do Fiscal-nfse é um só:
 *
 * - sucesso: `{error: false, message, data}` (ou 204 sem corpo; ou o arquivo cru em XML/PDF);
 * - erro: `{code, message, errors}`, com `errors` vazio ou `{campo: [mensagens]}`.
 *
 * Nada aqui lança exceção por causa da resposta: rede caída, corpo fora do contrato e erro
 * da API viram um DTO com `has_error`. A única exceção possível é a de configuração.
 */
abstract class FiscalNfseSdkBaseGateway
{
    private const JSON = 'application/json';

    /** Segmento usado no lugar de um id vazio: nunca casa com um recurso. */
    private const MISSING_ID = '-';

    /** Textos com que o PzRequest sinaliza que nem houve resposta (ver `PzRequestGuzzle`). */
    private const TRANSPORT_FAILURES = ['Connection timed out after', 'Uncategorised exception occurred.'];

    /**
     * @param  Closure(): PzRequestInterface  $requestFactory  cria um transporte novo por chamada
     */
    public function __construct(
        protected readonly FiscalNfseSdkConfig $config,
        protected readonly Closure $requestFactory,
    ) {
    }

    /**
     * Requisição autenticada, com os timeouts da configuração.
     *
     * @throws \Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException
     */
    protected function request(string $path, string $accept = self::JSON): PzRequestInterface
    {
        $this->config->assertUsable();

        /** @var PzRequestInterface $request */
        $request = ($this->requestFactory)();

        return $request
            ->endpoint($this->config->apiUrl($path))
            ->setConnectTimeout($this->config->connectTimeout)
            ->setReadTimeout($this->config->timeout)
            ->setTimeout($this->config->timeout)
            ->addHeader('Accept', $accept)
            ->withBearer($this->config->token);
    }

    /**
     * Caminho com os parâmetros escapados: `path('/fiscal/nfses/%s', $id)`. Um id com `/` ou
     * `?` não pode mudar a rota chamada.
     *
     * Id vazio vira `-`: sem isso, `nfseFind('')` chamaria `GET /fiscal/nfses` (a listagem) e
     * `issuerDelete('')` um `DELETE` na coleção. Com o `-`, a API responde 404 NOT_FOUND, como
     * para qualquer id inexistente — sem exceção, dentro do contrato do SDK.
     */
    protected function path(string $format, string|int ...$params): string
    {
        return vsprintf($format, array_map(
            static fn (string|int $value): string => trim((string) $value) === '' ? self::MISSING_ID : rawurlencode((string) $value),
            $params,
        ));
    }

    /**
     * Erros de validação local do DTO de entrada, no mesmo formato do 422 da API — sem ir à
     * rede. `null` quando o DTO é válido.
     *
     * @template T of FiscalNfseSdkResultDto
     *
     * @param  class-string<T>  $resultClass
     * @return T|null
     */
    protected function rejectInvalid(string $resultClass, FiscalNfseSdkInputDto ...$inputs): ?FiscalNfseSdkResultDto
    {
        $errors = [];
        foreach ($inputs as $input) {
            $errors += $input->validationErrors();
        }

        return $errors === [] ? null : $resultClass::validationFailure($errors);
    }

    /**
     * Resposta JSON → DTO de retorno. No 2xx, `$mapData` recebe o `data` do envelope e devolve
     * as propriedades do DTO (ex.: `fn ($data) => ['nfse' => $data]`).
     *
     * @template T of FiscalNfseSdkResultDto
     *
     * @param  class-string<T>  $resultClass
     * @param  (Closure(mixed): array<string, mixed>)|null  $mapData
     * @return T
     */
    protected function toResult(string $resultClass, PzResponse $response, ?Closure $mapData = null): FiscalNfseSdkResultDto
    {
        if (! $this->isSuccess($response)) {
            return $resultClass::from($this->errorValues($response));
        }

        if ($response->statusCode === 204) {
            return $resultClass::from($this->successValues($response, ''));
        }

        $envelope = json_decode($response->content, true);

        if (! is_array($envelope) || ! array_key_exists('data', $envelope)) {
            return $this->unexpected($resultClass, $response->statusCode, 'o corpo não é o envelope {error, message, data}.');
        }

        $message = is_scalar($envelope['message'] ?? null) ? (string) $envelope['message'] : '';

        try {
            return $resultClass::from([
                ...$this->successValues($response, $message),
                ...($mapData !== null ? $mapData($envelope['data']) : []),
            ]);
        } catch (PzDtoException $exception) {
            return $this->unexpected($resultClass, $response->statusCode, $exception->getMessage());
        }
    }

    /**
     * Resposta de arquivo (XML/PDF) → `FiscalNfseSdkFileResultDto`, com os bytes intactos.
     */
    protected function toFileResult(PzResponse $response, string $contentType, string $filename = ''): FiscalNfseSdkFileResultDto
    {
        if (! $this->isSuccess($response)) {
            return FiscalNfseSdkFileResultDto::from($this->errorValues($response));
        }

        $result = FiscalNfseSdkFileResultDto::from($this->successValues($response, ''));
        $result->content = $response->content;
        $result->content_type = $contentType;
        $result->filename = $filename;

        return $result;
    }

    private function isSuccess(PzResponse $response): bool
    {
        return $response->statusCode >= 200 && $response->statusCode < 300;
    }

    /**
     * @return array<string, mixed>
     */
    private function successValues(PzResponse $response, string $message): array
    {
        return [
            'has_error' => false,
            'error_code' => '',
            'error_message' => '',
            'errors' => [],
            'http_status' => $response->statusCode,
            'message' => $message,
        ];
    }

    /**
     * Erro no envelope `{code, message, errors}`, ou — sem resposta da API — falha de rede.
     *
     * @return array<string, mixed>
     */
    private function errorValues(PzResponse $response): array
    {
        if ($this->isTransportFailure($response)) {
            return [
                'has_error' => true,
                'error_code' => FiscalNfseSdkErrorCodeEnum::CONNECTION_FAILED->value,
                'error_message' => trim('FiscalNfseSdk: sem resposta do Fiscal-nfse — '.$response->statusText.'. '.$response->content),
                'errors' => [],
                'http_status' => $response->statusCode,
            ];
        }

        $content = json_decode($response->content, true);
        $content = is_array($content) ? $content : [];
        $message = is_scalar($content['message'] ?? null) ? (string) $content['message'] : '';

        return [
            'has_error' => true,
            'error_code' => is_scalar($content['code'] ?? null) ? (string) $content['code'] : '',
            'error_message' => $message !== '' ? $message : $response->statusText,
            'errors' => $this->fieldErrors($content['errors'] ?? null),
            'http_status' => $response->statusCode,
        ];
    }

    /**
     * Normaliza `errors` para `['campo' => ['mensagem', ...]]`: a API devolve `[]` quando não
     * há erro de campo e um mapa quando há.
     *
     * @return array<string, array<int, string>>
     */
    private function fieldErrors(mixed $errors): array
    {
        if (! is_array($errors)) {
            return [];
        }

        $normalized = [];
        foreach ($errors as $field => $messages) {
            $normalized[(string) $field] = array_values(array_map(
                'strval',
                array_filter((array) $messages, 'is_scalar'),
            ));
        }

        return $normalized;
    }

    private function isTransportFailure(PzResponse $response): bool
    {
        foreach (self::TRANSPORT_FAILURES as $prefix) {
            if (str_starts_with($response->statusText, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @template T of FiscalNfseSdkResultDto
     *
     * @param  class-string<T>  $resultClass
     * @return T
     */
    private function unexpected(string $resultClass, int $status, string $reason): FiscalNfseSdkResultDto
    {
        return $resultClass::from([
            'has_error' => true,
            'error_code' => FiscalNfseSdkErrorCodeEnum::UNEXPECTED_RESPONSE->value,
            'error_message' => sprintf('FiscalNfseSdk: resposta fora do contrato (HTTP %d): %s', $status, $reason),
            'errors' => [],
            'http_status' => $status,
        ]);
    }
}
