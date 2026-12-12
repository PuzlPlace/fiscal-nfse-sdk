<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Features\Laravel\Fixtures;

use Illuminate\Container\Container;

/**
 * Container que finge ser uma aplicação Laravel o suficiente para exercitar o provider:
 * `runningInConsole()` e `basePath()` são tudo de que ele precisa.
 *
 * Substitui o orchestra/testbench — que traria o framework inteiro para testar dois métodos.
 */
final class AppStub extends Container
{
    public function __construct(
        private readonly bool $console = true,
    ) {
    }

    public function runningInConsole(): bool
    {
        return $this->console;
    }

    public function basePath(string $path = ''): string
    {
        return sys_get_temp_dir().'/fiscalnfsesdk-test/'.ltrim($path, '/');
    }
}
