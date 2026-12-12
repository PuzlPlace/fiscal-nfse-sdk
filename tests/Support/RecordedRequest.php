<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Support;

/**
 * Uma requisição que o SDK tentou enviar, capturada pelo `PzRequestSpy`.
 */
final class RecordedRequest
{
    /**
     * @param  array<string, string>  $headers
     * @param  array<string, mixed>  $queries
     * @param  array<string, mixed>|string  $body
     */
    public function __construct(
        public readonly string $method,
        public readonly string $endpoint,
        public readonly array $headers,
        public readonly array $queries,
        public readonly array|string $body,
        public readonly int $connectTimeout,
        public readonly int $readTimeout,
        public readonly int $timeout,
    ) {
    }

    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return null;
    }

    /**
     * O corpo como ele iria pelo fio (JSON), decodificado de volta — é o que a API leria.
     *
     * @return array<string, mixed>
     */
    public function json(): array
    {
        $decoded = json_decode(json_encode($this->body, JSON_THROW_ON_ERROR), true);

        return is_array($decoded) ? $decoded : [];
    }
}
