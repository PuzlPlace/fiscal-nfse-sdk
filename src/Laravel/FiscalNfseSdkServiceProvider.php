<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Laravel;

use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use Puzl\FiscalNfseSdk\FiscalNfseSdkClient;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Illuminate\Support\ServiceProvider;

/**
 * Service Provider do FiscalNfseSdk, registrado por auto-discovery (`extra.laravel` do
 * `composer.json`).
 *
 * - `register()`: mescla `config/fiscalnfsesdk.php` e vincula o contrato.
 * - `boot()`: registra o `publishes` da tag `fiscalnfsesdk-config`, só em console.
 *
 * Não vincula `PzRequestInterface`: o SDK cria o transporte por chamada. Um bind
 * compartilhado no container é justamente o que faria estado vazar entre chamadas.
 *
 * A configuração NÃO é validada aqui: um projeto que instalou o pacote e ainda não
 * configurou o Fiscal-nfse precisa continuar subindo.
 */
class FiscalNfseSdkServiceProvider extends ServiceProvider
{
    public const CONFIG_PATH = __DIR__.'/../../config/fiscalnfsesdk.php';

    public const PUBLISH_TAG = 'fiscalnfsesdk-config';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_PATH, 'fiscalnfsesdk');

        $this->app->singleton(
            FiscalNfseSdkClientInterface::class,
            static fn (): FiscalNfseSdkClientInterface => new FiscalNfseSdkClient(FiscalNfseSdkConfig::fromLaravelConfig()),
        );

        // Sem alias para a classe concreta, de propósito: depois de `FiscalNfseSdk::fake()` o
        // container entrega o fake, e quem tivesse pedido `FiscalNfseSdkClient` levaria um
        // TypeError. Injete a interface.
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                self::CONFIG_PATH => $this->configPath('fiscalnfsesdk.php'),
            ], self::PUBLISH_TAG);
        }
    }

    protected function configPath(string $file): string
    {
        return function_exists('config_path')
            ? config_path($file)
            : $this->app->basePath('config/'.$file);
    }
}
