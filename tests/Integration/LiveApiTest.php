<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Integration;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Factory\FiscalNfseSdkClientFactory;
use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use PHPUnit\Framework\TestCase;

/**
 * Contrato contra um Fiscal-nfse de verdade — opcional, só LEITURA (nada é criado nem alterado).
 *
 *     FISCAL_NFSE_IT_BASE_URL=http://fiscal-nfse.test FISCAL_NFSE_IT_TOKEN=... vendor/bin/phpunit --testsuite Integration
 *
 * Sem as variáveis, a suíte se pula. Serve para conferir, depois de uma mudança na API, que
 * as respostas reais ainda cabem nos DTOs do SDK (nenhum `UNEXPECTED_RESPONSE`).
 */
final class LiveApiTest extends TestCase
{
    private FiscalNfseSdkClientInterface $client;

    protected function setUp(): void
    {
        $baseUrl = (string) getenv('FISCAL_NFSE_IT_BASE_URL');
        $token = (string) getenv('FISCAL_NFSE_IT_TOKEN');

        if ($baseUrl === '' || $token === '') {
            self::markTestSkipped('Defina FISCAL_NFSE_IT_BASE_URL e FISCAL_NFSE_IT_TOKEN para rodar contra a API.');
        }

        $this->client = FiscalNfseSdkClientFactory::make(['base_url' => $baseUrl, 'token' => $token]);
    }

    public function test_wrong_token_is_refused(): void
    {
        $client = FiscalNfseSdkClientFactory::make(['base_url' => (string) getenv('FISCAL_NFSE_IT_BASE_URL'), 'token' => str_repeat('x', 40)]);

        self::assertSame(FiscalNfseSdkErrorCodeEnum::AUTH_INVALID, $client->issuerList()->getErrorCode());
    }

    public function test_lists_fit_the_dtos(): void
    {
        foreach ([$this->client->issuerList(), $this->client->nfseList(), $this->client->webhookEventList()] as $page) {
            self::assertTrue($page->isSuccess(), $page->error_code.' '.$page->error_message);
        }
    }

    public function test_every_listed_nfse_fits_the_dtos(): void
    {
        foreach ($this->client->nfseList()->items as $item) {
            $nfse = $this->client->nfseFind((string) $item->public_id, ...FiscalNfseSdkNfseIncludeEnum::cases());
            $events = $this->client->nfseEventList((string) $item->public_id);

            self::assertTrue($nfse->isSuccess(), $nfse->error_code.' '.$nfse->error_message);
            self::assertSame($item->public_id, $nfse->nfse?->public_id);
            self::assertNotNull($nfse->nfse?->statusEnum(), 'estado desconhecido pelo SDK: '.$nfse->nfse?->status);
            self::assertTrue($events->isSuccess(), $events->error_code.' '.$events->error_message);
        }
    }

    public function test_tax_reference_and_not_found(): void
    {
        $versions = $this->client->taxReferenceVersions();

        self::assertTrue($versions->isSuccess(), $versions->error_code.' '.$versions->error_message);
        self::assertNotSame([], $versions->versions());
        self::assertTrue($this->client->nfseFind('01J8ZK3F2Q9W6C4D7E1H5M8N0P')->isNotFound());
    }
}
