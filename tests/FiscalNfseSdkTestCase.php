<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests;

use Puzl\FiscalNfseSdk\FiscalNfseSdkClient;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Puzl\FiscalNfseSdk\Tests\Support\PzRequestRecorder;
use Puzl\FiscalNfseSdk\Tests\Support\RecordedRequest;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\TestCase;

/**
 * Base da suíte: sobe um container com o repositório de config e aponta as Facades para ele.
 *
 * Não há orchestra/testbench: o SDK depende de `illuminate/support`, não do framework inteiro,
 * e um `Container` puro cobre o que ele usa. Em compensação, o estado global (Facade +
 * Container) é desmontado no teardown, senão um teste contamina o seguinte.
 */
abstract class FiscalNfseSdkTestCase extends TestCase
{
    /** Host propositalmente inexistente: requisição que escapar do dublê falha em DNS. */
    protected const BASE_URL = 'https://nfse.fiscalnfsesdk.test';

    protected const TOKEN = 'token-de-teste-com-mais-de-32-caracteres-0001';

    protected const WEBHOOK_SECRET = 'whsec_MfKQ9r8GKYqrTwjUPD8ILPZIo2LaLaSw';

    protected const ISSUER_ID = '01J0Q7V8K2M4N6P8R0S2T4V6X8';

    protected const NFSE_ID = '01J8ZK3F2Q9W6C4D7E1H5M8N0P';

    protected const EVENT_ID = '01J8ZM0A1B2C3D4E5F6G7H8J9K';

    protected Container $container;

    protected PzRequestRecorder $recorder;

    /**
     * @return array<string, mixed>
     */
    protected function configValues(): array
    {
        return [
            'base_url' => self::BASE_URL,
            'token' => self::TOKEN,
            'timeout' => 30,
            'connect_timeout' => 10,
            'webhook_secret' => self::WEBHOOK_SECRET,
            'webhook_tolerance' => 300,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->recorder = new PzRequestRecorder();

        $this->container = new Container();
        Container::setInstance($this->container);
        $this->container->singleton('config', fn (): ConfigRepository => new ConfigRepository(['fiscalnfsesdk' => $this->configValues()]));
        Facade::setFacadeApplication($this->container);
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);

        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function makeClient(array $overrides = [], ?\Closure $clock = null): FiscalNfseSdkClient
    {
        return new FiscalNfseSdkClient(
            FiscalNfseSdkConfig::fromArray([...$this->configValues(), ...$overrides]),
            $this->recorder->factory(),
            $clock,
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function fixture(string $name): array
    {
        $content = file_get_contents(__DIR__.'/Fixtures/'.$name.'.json');

        return json_decode((string) $content, true, 512, JSON_THROW_ON_ERROR);
    }

    protected function assertApiRequest(RecordedRequest $request, string $method, string $path, string $accept = 'application/json'): void
    {
        self::assertSame($method, $request->method);
        self::assertSame(self::BASE_URL.'/api'.$path, $request->endpoint);
        self::assertSame($accept, $request->header('Accept'));
        self::assertSame('Bearer '.self::TOKEN, $request->header('Authorization'));
        self::assertSame(30, $request->timeout);
        self::assertSame(30, $request->readTimeout);
        self::assertSame(10, $request->connectTimeout);
    }
}
