<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Factory;

use Closure;
use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use Puzl\FiscalNfseSdk\FiscalNfseSdkClient;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Criação do client fora do Laravel — scripts, workers, testes de integração de quem não tem
 * container à disposição.
 *
 * Dentro do Laravel prefira a facade `FiscalNfseSdk` ou a injeção de `FiscalNfseSdkClientInterface`:
 * o provider já resolve a configuração publicada.
 */
final class FiscalNfseSdkClientFactory
{
    /**
     * @param  array<string, mixed>  $config  mesmas chaves de config/fiscalnfsesdk.php
     * @param  (Closure(): PzRequestInterface)|null  $requestFactory
     */
    public static function make(array $config, ?Closure $requestFactory = null): FiscalNfseSdkClientInterface
    {
        return new FiscalNfseSdkClient(FiscalNfseSdkConfig::fromArray($config), $requestFactory);
    }
}
