<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Support;

use Puzl\PzRequest\Contract\PzRequestInterface;
use Puzl\PzRequest\PzResponse;
use Puzl\PzRequest\Enum\PzRequestMethodEnum;

/**
 * Dublê de `PzRequestInterface` que registra a requisição em vez de enviá-la.
 *
 * Falsificar neste nível — e não com `Http::fake()` — é obrigatório: o `PzRequestGuzzle`
 * instancia o `GuzzleHttp\Client` direto, sem o client HTTP do Laravel. Em compensação, tudo
 * do SDK acima do transporte (headers, corpo, mapeamento da resposta) roda de verdade.
 *
 * Nenhum socket é aberto por esta suíte.
 */
final class PzRequestSpy implements PzRequestInterface
{
    private string $endpointValue = '';

    /** @var array<string, string> */
    private array $headers = [];

    /** @var array<string, mixed> */
    private array $queries = [];

    /** @var array<string, mixed>|string */
    private array|string $body = [];

    private bool $formUrlEncoded = false;

    private int $connectTimeout = 30;

    private int $readTimeout = 30;

    private int $timeout = 30;

    public function __construct(
        private readonly PzRequestRecorder $recorder,
    ) {
    }

    public function endpoint(string $value): self
    {
        $this->endpointValue = $value;

        return $this;
    }

    public function addHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;

        return $this;
    }

    public function addHeaders(array $keyValue): self
    {
        foreach ($keyValue as $name => $value) {
            $this->addHeader((string) $name, (string) $value);
        }

        return $this;
    }

    public function addQuery(string $name, mixed $value): self
    {
        $this->queries[$name] = $value;

        return $this;
    }

    public function addQueries(array $keyValue): self
    {
        foreach ($keyValue as $name => $value) {
            $this->addQuery((string) $name, $value);
        }

        return $this;
    }

    public function addParam(string $name, string $value): self
    {
        return $this;
    }

    public function addBody(array|string $value): self
    {
        $this->body = $value;

        return $this;
    }

    public function addMultipart(string $name, string $contents, ?string $filename = null): self
    {
        return $this;
    }

    public function addMultiparts(array $multiparts): self
    {
        return $this;
    }

    public function asFormUrlEncoded(bool $value = true): self
    {
        $this->formUrlEncoded = $value;

        return $this;
    }

    public function withBearer(string $token): self
    {
        return $this->addHeader('Authorization', 'Bearer '.$token);
    }

    public function withBasicAuth(string $username, string $password): self
    {
        return $this->addHeader('Authorization', 'Basic '.base64_encode($username.':'.$password));
    }

    public function setConnectTimeout(int $seconds): self
    {
        $this->connectTimeout = $seconds;

        return $this;
    }

    public function setReadTimeout(int $seconds): self
    {
        $this->readTimeout = $seconds;

        return $this;
    }

    public function setTimeout(int $seconds): self
    {
        $this->timeout = $seconds;

        return $this;
    }

    public function setTimeouts(int $seconds): self
    {
        $this->connectTimeout = $this->readTimeout = $this->timeout = $seconds;

        return $this;
    }

    public function getConnectTimeout(): int
    {
        return $this->connectTimeout;
    }

    public function getReadTimeout(): int
    {
        return $this->readTimeout;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getAsFormUrlEncoded(): bool
    {
        return $this->formUrlEncoded;
    }

    public function getBodyAsString(): string
    {
        return is_string($this->body) ? $this->body : (string) json_encode($this->body);
    }

    public function execute(PzRequestMethodEnum $httpMethod = PzRequestMethodEnum::GET): PzResponse
    {
        return $this->recorder->record(new RecordedRequest(
            $httpMethod->name,
            $this->endpointValue,
            $this->headers,
            $this->queries,
            $this->body,
            $this->connectTimeout,
            $this->readTimeout,
            $this->timeout,
        ));
    }

    public function get(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::GET);
    }

    public function post(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::POST);
    }

    public function put(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::PUT);
    }

    public function patch(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::PATCH);
    }

    public function delete(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::DELETE);
    }

    public function head(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::HEAD);
    }

    public function options(): PzResponse
    {
        return $this->execute(PzRequestMethodEnum::OPTIONS);
    }

    public function prepare(): self
    {
        return $this;
    }
}
