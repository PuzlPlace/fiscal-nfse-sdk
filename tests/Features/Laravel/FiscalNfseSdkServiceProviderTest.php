<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Features\Laravel;

use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use Puzl\FiscalNfseSdk\FiscalNfseSdkClient;
use Puzl\FiscalNfseSdk\Laravel\FiscalNfseSdk;
use Puzl\FiscalNfseSdk\Laravel\FiscalNfseSdkServiceProvider;
use Puzl\FiscalNfseSdk\Testing\FiscalNfseSdkClientFake;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use Puzl\FiscalNfseSdk\Tests\Features\Laravel\Fixtures\AppStub;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;

final class FiscalNfseSdkServiceProviderTest extends FiscalNfseSdkTestCase
{
    /**
     * @param  array<string, mixed>  $config
     */
    private function boot(array $config = []): AppStub
    {
        $app = new AppStub();
        $app->singleton('config', static fn (): ConfigRepository => new ConfigRepository(['fiscalnfsesdk' => $config]));
        Container::setInstance($app);
        Facade::setFacadeApplication($app);

        $provider = new FiscalNfseSdkServiceProvider($app);
        $provider->register();
        $provider->boot();

        return $app;
    }

    public function test_config_defaults_are_merged(): void
    {
        $app = $this->boot();

        $config = $app->make('config')->get('fiscalnfsesdk');

        self::assertArrayHasKey('base_url', $config);
        self::assertArrayHasKey('webhook_tolerance', $config);
    }

    public function test_contract_resolves_to_a_singleton_client_without_validating_config(): void
    {
        $app = $this->boot();

        $client = $app->make(FiscalNfseSdkClientInterface::class);

        self::assertInstanceOf(FiscalNfseSdkClient::class, $client);
        self::assertSame($client, $app->make(FiscalNfseSdkClientInterface::class));
        self::assertFalse($client->isConfigured());
    }

    public function test_client_reads_the_published_config(): void
    {
        $app = $this->boot(['base_url' => 'https://nfse.exemplo.com/', 'token' => 'abc']);

        self::assertTrue($app->make(FiscalNfseSdkClientInterface::class)->isConfigured());
    }

    public function test_facade_fake_swaps_the_contract(): void
    {
        $app = $this->boot();

        $fake = FiscalNfseSdk::fake();
        $fake->configured = false;

        self::assertInstanceOf(FiscalNfseSdkClientFake::class, $app->make(FiscalNfseSdkClientInterface::class));
        self::assertFalse(FiscalNfseSdk::isConfigured());
        self::assertSame(202, FiscalNfseSdk::nfseSync('X')->http_status);
        self::assertSame(1, $fake->callCount('nfseSync'));
    }

    public function test_publishes_the_config_file(): void
    {
        $this->boot();

        $paths = FiscalNfseSdkServiceProvider::pathsToPublish(FiscalNfseSdkServiceProvider::class, FiscalNfseSdkServiceProvider::PUBLISH_TAG);

        self::assertArrayHasKey(FiscalNfseSdkServiceProvider::CONFIG_PATH, $paths);
        self::assertFileExists(FiscalNfseSdkServiceProvider::CONFIG_PATH);
    }
}
