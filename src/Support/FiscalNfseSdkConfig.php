<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support;

use Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException;
use Illuminate\Support\Facades\Config;

/**
 * Configuração do SDK, imutável e validada sob demanda.
 *
 * A validação é preguiçosa de propósito — acontece na primeira chamada, não no boot do
 * provider. Um projeto que instalou o pacote e ainda não configurou o Fiscal-nfse continua
 * subindo normalmente; quem paga o preço é quem tentar usar, e aí o erro é explícito.
 */
final class FiscalNfseSdkConfig
{
    /** Nome da variável de ambiente de cada chave, para a mensagem de erro. */
    public const ENV_KEYS = [
        'base_url' => 'FISCAL_NFSE_BASE_URL',
        'token' => 'FISCAL_NFSE_API_TOKEN',
        'timeout' => 'FISCAL_NFSE_TIMEOUT',
        'connect_timeout' => 'FISCAL_NFSE_CONNECT_TIMEOUT',
        'webhook_secret' => 'FISCAL_NFSE_WEBHOOK_SECRET',
        'webhook_tolerance' => 'FISCAL_NFSE_WEBHOOK_TOLERANCE',
    ];

    /** Prefixo do segredo de webhook no padrão Standard Webhooks. */
    public const WEBHOOK_SECRET_PREFIX = 'whsec_';

    /**
     * 30 s: o DANFSe e a pré-visualização são gerados na hora pela API. O resto responde bem
     * abaixo disso (toda operação no provedor é assíncrona, em job).
     */
    public const DEFAULT_TIMEOUT = 30;

    public const DEFAULT_CONNECT_TIMEOUT = 10;

    /** Janela aceita entre o `webhook-timestamp` e o relógio local (Standard Webhooks: 5 min). */
    public const DEFAULT_WEBHOOK_TOLERANCE = 300;

    public function __construct(
        public readonly string $baseUrl,
        #[\SensitiveParameter]
        public readonly string $token,
        public readonly int $timeout = self::DEFAULT_TIMEOUT,
        public readonly int $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT,
        #[\SensitiveParameter]
        public readonly string $webhookSecret = '',
        public readonly int $webhookTolerance = self::DEFAULT_WEBHOOK_TOLERANCE,
    ) {
    }

    /**
     * Constrói a partir de um array cru — o caminho usado fora do Laravel e pelos testes.
     *
     * @param  array<string, mixed>  $values  mesmas chaves de config/fiscalnfsesdk.php
     */
    public static function fromArray(array $values): self
    {
        return new self(
            baseUrl: self::normalizeBaseUrl(self::str($values, 'base_url')),
            token: self::str($values, 'token'),
            timeout: self::positiveInt($values, 'timeout', self::DEFAULT_TIMEOUT),
            connectTimeout: self::positiveInt($values, 'connect_timeout', self::DEFAULT_CONNECT_TIMEOUT),
            webhookSecret: self::str($values, 'webhook_secret'),
            webhookTolerance: self::positiveInt($values, 'webhook_tolerance', self::DEFAULT_WEBHOOK_TOLERANCE),
        );
    }

    /**
     * Constrói a partir de `config('fiscalnfsesdk.*')`.
     *
     * Usa a Facade `Config` em vez do helper `config()`: o helper vive no pacote Foundation,
     * que este SDK não exige.
     */
    public static function fromLaravelConfig(): self
    {
        /** @var array<string, mixed> $values */
        $values = (array) Config::get('fiscalnfsesdk', []);

        return self::fromArray($values);
    }

    /**
     * URL e token estão preenchidos? Não faz HTTP nem lança exceção — serve para o produto
     * esconder a emissão de NFS-e enquanto a integração não está configurada.
     */
    public function isConfigured(): bool
    {
        return $this->baseUrl !== '' && $this->token !== '';
    }

    /**
     * @throws FiscalNfseSdkConfigurationException
     */
    public function assertUsable(): void
    {
        if ($this->baseUrl === '') {
            throw FiscalNfseSdkConfigurationException::missing('base_url', self::ENV_KEYS['base_url']);
        }

        if (! preg_match('#^https?://[^/\s]+#i', $this->baseUrl)) {
            throw FiscalNfseSdkConfigurationException::invalid('base_url', self::ENV_KEYS['base_url'], 'uma URL http(s), ex.: https://nfse.exemplo.com.br');
        }

        if ($this->token === '') {
            throw FiscalNfseSdkConfigurationException::missing('token', self::ENV_KEYS['token']);
        }
    }

    /**
     * Chave HMAC do webhook: o segredo sem o prefixo `whsec_`, decodificado de base64 — a
     * mesma conta que a API faz para assinar.
     *
     * @throws FiscalNfseSdkConfigurationException
     */
    public function webhookKey(): string
    {
        if ($this->webhookSecret === '') {
            throw FiscalNfseSdkConfigurationException::missing('webhook_secret', self::ENV_KEYS['webhook_secret']);
        }

        $encoded = str_starts_with($this->webhookSecret, self::WEBHOOK_SECRET_PREFIX)
            ? substr($this->webhookSecret, strlen(self::WEBHOOK_SECRET_PREFIX))
            : '';
        $key = base64_decode($encoded, true);

        if ($key === false || $key === '') {
            throw FiscalNfseSdkConfigurationException::invalid(
                'webhook_secret',
                self::ENV_KEYS['webhook_secret'],
                'o mesmo NFSE_WEBHOOK_SECRET do Fiscal-nfse (whsec_ + base64)',
            );
        }

        return $key;
    }

    /**
     * URL completa de uma rota da API (`/fiscal/nfses` → `{base}/api/fiscal/nfses`).
     */
    public function apiUrl(string $path): string
    {
        return $this->baseUrl.'/api'.$path;
    }

    /**
     * Sem barra final e sem `/api`: o SDK acrescenta `/api` em toda rota, e quem copia a URL
     * do Swagger costuma trazer os dois.
     */
    private static function normalizeBaseUrl(string $url): string
    {
        $url = rtrim($url, '/');

        return preg_replace('#/api$#i', '', $url) ?? $url;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private static function str(array $values, string $key): string
    {
        $value = $values[$key] ?? null;

        return is_scalar($value) ? trim((string) $value) : '';
    }

    /**
     * Vazio, zero ou lixo voltam ao padrão: um `(int) env('X')` no config transformaria
     * `FISCAL_NFSE_TIMEOUT=` em zero, e zero no Guzzle é "sem timeout".
     *
     * @param  array<string, mixed>  $values
     */
    private static function positiveInt(array $values, string $key, int $default): int
    {
        $value = $values[$key] ?? null;

        return is_numeric($value) && (int) $value > 0 ? (int) $value : $default;
    }
}
