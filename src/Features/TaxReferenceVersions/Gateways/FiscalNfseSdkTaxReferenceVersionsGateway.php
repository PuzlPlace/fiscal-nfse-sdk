<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos\FiscalNfseSdkTaxReferenceVersionsResultDto;

/**
 * GET /api/tax-reference/versions — 200 com a versão de cada tabela fiscal (dataset).
 */
final class FiscalNfseSdkTaxReferenceVersionsGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/versions';

    public function execute(): FiscalNfseSdkTaxReferenceVersionsResultDto
    {
        $response = $this->request(self::ENDPOINT)->get();

        return $this->toResult(FiscalNfseSdkTaxReferenceVersionsResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
