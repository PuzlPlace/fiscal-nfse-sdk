<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Support;

use Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FiscalNfseSdkConfigTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function baseUrls(): array
    {
        return [
            'limpa' => ['https://nfse.exemplo.com', 'https://nfse.exemplo.com'],
            'barra final' => ['https://nfse.exemplo.com/', 'https://nfse.exemplo.com'],
            'com /api' => ['https://nfse.exemplo.com/api', 'https://nfse.exemplo.com'],
            'com /api/' => ['https://nfse.exemplo.com/api/', 'https://nfse.exemplo.com'],
            'subpasta' => ['https://exemplo.com/nfse/', 'https://exemplo.com/nfse'],
        ];
    }

    #[DataProvider('baseUrls')]
    public function test_base_url_is_normalized(string $configured, string $expected): void
    {
        $config = FiscalNfseSdkConfig::fromArray(['base_url' => $configured, 'token' => 't']);

        self::assertSame($expected, $config->baseUrl);
        self::assertSame($expected.'/api/fiscal/nfses', $config->apiUrl('/fiscal/nfses'));
    }

    public function test_numeric_values_fall_back_to_defaults_when_empty_or_invalid(): void
    {
        $config = FiscalNfseSdkConfig::fromArray(['timeout' => '', 'connect_timeout' => 'abc', 'webhook_tolerance' => 0]);

        self::assertSame(30, $config->timeout);
        self::assertSame(10, $config->connectTimeout);
        self::assertSame(300, $config->webhookTolerance);
    }

    public function test_numeric_strings_are_accepted(): void
    {
        $config = FiscalNfseSdkConfig::fromArray(['timeout' => '45', 'connect_timeout' => 5]);

        self::assertSame(45, $config->timeout);
        self::assertSame(5, $config->connectTimeout);
    }

    public function test_is_configured_needs_url_and_token(): void
    {
        self::assertFalse(FiscalNfseSdkConfig::fromArray([])->isConfigured());
        self::assertFalse(FiscalNfseSdkConfig::fromArray(['base_url' => 'https://x'])->isConfigured());
        self::assertTrue(FiscalNfseSdkConfig::fromArray(['base_url' => 'https://x', 'token' => 't'])->isConfigured());
    }

    public function test_missing_base_url_names_the_env_variable(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_BASE_URL');

        FiscalNfseSdkConfig::fromArray(['token' => 't'])->assertUsable();
    }

    public function test_missing_token_names_the_env_variable(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_API_TOKEN');

        FiscalNfseSdkConfig::fromArray(['base_url' => 'https://x'])->assertUsable();
    }

    public function test_base_url_without_scheme_is_rejected(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_BASE_URL');

        FiscalNfseSdkConfig::fromArray(['base_url' => 'nfse.exemplo.com', 'token' => 't'])->assertUsable();
    }

    public function test_webhook_key_decodes_the_secret(): void
    {
        $config = FiscalNfseSdkConfig::fromArray(['webhook_secret' => 'whsec_'.base64_encode('chave-de-24-bytes-123456')]);

        self::assertSame('chave-de-24-bytes-123456', $config->webhookKey());
    }

    public function test_webhook_key_requires_the_secret(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_WEBHOOK_SECRET');

        FiscalNfseSdkConfig::fromArray([])->webhookKey();
    }

    public function test_webhook_key_rejects_secret_without_prefix(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('whsec_');

        FiscalNfseSdkConfig::fromArray(['webhook_secret' => base64_encode('qualquer-coisa')])->webhookKey();
    }
}
