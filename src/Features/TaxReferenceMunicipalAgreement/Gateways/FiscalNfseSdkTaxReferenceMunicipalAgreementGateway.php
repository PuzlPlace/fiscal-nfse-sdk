<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto;

/**
 * GET /api/tax-reference/municipal-agreements?c_mun=&tp_amb=&issuer_public_id= — 200 com o
 * convênio do município (com cache na API).
 */
final class FiscalNfseSdkTaxReferenceMunicipalAgreementGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/municipal-agreements';

    public function execute(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto $input): FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($input->toPayload())->get();

        return $this->toResult(FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto::class, $response, static fn (mixed $data): array => ['agreement' => $data]);
    }
}
