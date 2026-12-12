<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Features\Bootstrap;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Contrato do pacote com quem o instala: composer.json, config publicável, .env.example,
 * higiene do código e o espelho gerado em dia com o snapshot da API.
 */
final class PackageBootstrapTest extends TestCase
{
    private const ROOT = __DIR__.'/../../..';

    /** @return array<string, mixed> */
    private function composer(): array
    {
        return json_decode((string) file_get_contents(self::ROOT.'/composer.json'), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_composer_declares_auto_discovery_autoload_and_repositories(): void
    {
        $composer = $this->composer();

        self::assertSame('puzl/fiscal-nfse-sdk', $composer['name']);
        self::assertSame(['Puzl\\FiscalNfseSdk\\Laravel\\FiscalNfseSdkServiceProvider'], $composer['extra']['laravel']['providers']);
        self::assertSame(['FiscalNfseSdk' => 'Puzl\\FiscalNfseSdk\\Laravel\\FiscalNfseSdk'], $composer['extra']['laravel']['aliases']);
        self::assertSame(['Puzl\\FiscalNfseSdk\\' => 'src/'], $composer['autoload']['psr-4']);
        self::assertArrayHasKey('puzl/pzdto', $composer['require']);
        self::assertArrayHasKey('puzl/pzrequest', $composer['require']);

        $urls = array_column($composer['repositories'], 'url');
        self::assertContains('https://github.com/PuzlPlace/PzDto.git', $urls);
        self::assertContains('https://github.com/PuzlPlace/PzRequest.git', $urls);
    }

    public function test_composer_has_no_hardcoded_version(): void
    {
        // A versão sai da tag git (CI de release), nunca do composer.json.
        self::assertArrayNotHasKey('version', $this->composer());
    }

    public function test_config_has_every_key_and_no_default_for_url_or_secrets(): void
    {
        $config = require self::ROOT.'/config/fiscalnfsesdk.php';

        self::assertSame(['base_url', 'token', 'timeout', 'connect_timeout', 'webhook_secret', 'webhook_tolerance'], array_keys($config));

        foreach (['base_url', 'token', 'webhook_secret'] as $key) {
            self::assertNull($config[$key], $key);
        }
    }

    public function test_env_example_lists_every_variable(): void
    {
        $env = (string) file_get_contents(self::ROOT.'/.env.example');

        foreach (['BASE_URL', 'API_TOKEN', 'TIMEOUT', 'CONNECT_TIMEOUT', 'WEBHOOK_SECRET', 'WEBHOOK_TOLERANCE'] as $key) {
            self::assertMatchesRegularExpression('/^FISCAL_NFSE_'.$key.'=/m', $env, $key);
        }
    }

    public function test_every_source_file_is_strict_and_free_of_debug_calls(): void
    {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::ROOT.'/src'));

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $source = (string) file_get_contents($file->getPathname());
            self::assertStringContainsString('declare(strict_types=1);', $source, $file->getPathname());
            self::assertDoesNotMatchRegularExpression('/\b(dd|dump|var_dump|print_r)\(/', $source, $file->getPathname());
        }
    }

    public function test_generated_mirror_is_in_sync_with_the_snapshot(): void
    {
        exec('command -v python3', $output, $missing);
        if ($missing !== 0) {
            self::markTestSkipped('python3 indisponível: o CI roda o tools/sync/generate.py --check à parte.');
        }

        exec('python3 '.escapeshellarg(self::ROOT.'/tools/sync/generate.py').' --check 2>&1', $lines, $status);

        self::assertSame(0, $status, implode("\n", $lines));
    }
}
