<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Resultado de qualquer chamada ao Fiscal-nfse.
 *
 * Nenhuma operação do SDK lança exceção por falha da API ou da rede: a falha vem aqui, em
 * `has_error`. É também o retorno direto das operações cujo sucesso é 204 sem corpo.
 *
 * Os DTOs de retorno de cada operação estendem esta classe e acrescentam o dado (`nfse`,
 * `issuer`, `items`...), que fica `null` (ou vazio) quando `has_error` é `true`.
 */
class FiscalNfseSdkResultDto extends FiscalNfseSdkDto
{
    public bool $has_error = false;

    /** Código do erro (`FNS-3001`, `NOT_FOUND`...); vazio no sucesso. Use `getErrorCode()`. */
    public string $error_code = '';

    public string $error_message = '';

    /**
     * Erros por campo, em notação de ponto: `['nfse_items.0.x_desc' => ['mensagem']]`.
     *
     * @var array<string, array<int, string>>
     */
    public array $errors = [];

    /** Status HTTP da resposta (no erro do SDK, o atribuído pelo código). */
    public int $http_status = 0;

    /** Mensagem de sucesso da API (ex.: "Sincronização com o provedor em processamento..."). */
    public string $message = '';

    /**
     * Falha de validação local do DTO de entrada, no mesmo formato do 422 da API — nada foi
     * enviado.
     *
     * @param  array<string, array<int, string>>  $errors
     */
    public static function validationFailure(array $errors): static
    {
        return static::from([
            'has_error' => true,
            'error_code' => FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR->value,
            'error_message' => 'FiscalNfseSdk: dados inválidos. Nada foi enviado à API.',
            'errors' => $errors,
            'http_status' => FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR->httpStatus(),
        ]);
    }

    /**
     * O erro de outro resultado (ex.: de uma chamada intermediária) no tipo deste.
     */
    public static function failureOf(FiscalNfseSdkResultDto $result): static
    {
        if ($result instanceof static) {
            return $result;
        }

        return static::from([
            'has_error' => true,
            'error_code' => $result->error_code,
            'error_message' => $result->error_message,
            'errors' => $result->errors,
            'http_status' => $result->http_status,
        ]);
    }

    public function isSuccess(): bool
    {
        return ! $this->has_error;
    }

    /**
     * Código do erro como enum, ou `null` quando não houve erro ou quando o código é
     * desconhecido por esta versão do SDK — trate esse `null` como falha genérica, nunca
     * como sucesso.
     */
    public function getErrorCode(): ?FiscalNfseSdkErrorCodeEnum
    {
        return $this->has_error ? FiscalNfseSdkErrorCodeEnum::tryFrom($this->error_code) : null;
    }

    /** 202: a API aceitou e vai processar em segundo plano. O desfecho chega por webhook. */
    public function isAccepted(): bool
    {
        return ! $this->has_error && $this->http_status === 202;
    }

    /** 422: dado inválido; detalhes em `errors`. */
    public function isValidationError(): bool
    {
        return $this->has_error && $this->http_status === 422;
    }

    /** 404: recurso inexistente. */
    public function isNotFound(): bool
    {
        return $this->has_error && $this->http_status === 404;
    }

    /** 429: limite de requisições. Espere antes de repetir. */
    public function isRateLimited(): bool
    {
        return $this->has_error && $this->http_status === 429;
    }

    /**
     * Fiscal-nfse (ou o provedor da NFS-e) indisponível: 5xx ou falha de rede.
     *
     * Decidido pelo status, e não pelo código: falha de conexão nem chega à API.
     */
    public function isServiceUnavailable(): bool
    {
        return $this->has_error && $this->http_status >= 500;
    }

    /**
     * Repetir a mesma chamada daqui a pouco tende a funcionar (espera, lock, indisponibilidade
     * ou rede). Repetir uma emissão é seguro: ela é idempotente pela `reference`.
     */
    public function isRetryable(): bool
    {
        // 2xx com corpo fora do contrato: a API JÁ executou a operação. Repetir duplicaria um
        // efeito colateral (outro cancelamento, outro emitente) e o corpo continuaria fora do DTO.
        if (! $this->has_error || ($this->http_status >= 200 && $this->http_status < 300)) {
            return false;
        }

        return $this->getErrorCode()?->isRetryable() ?? ($this->http_status >= 500 || $this->http_status === 429);
    }

    /**
     * Primeira mensagem de erro de campo, ou `null` quando não há nenhuma — atalho para
     * mostrar ao usuário a primeira coisa que a API reclamou num 422.
     */
    public function firstFieldError(): ?string
    {
        foreach ($this->errors as $messages) {
            foreach ((array) $messages as $message) {
                if (is_scalar($message) && (string) $message !== '') {
                    return (string) $message;
                }
            }
        }

        return null;
    }
}
