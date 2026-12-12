<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterResultDto;

/**
 * GET /api/tax-reference/municipal-parameters?c_mun=&c_trib_nac=&competence=&issuer_public_id= —
 * 200 com a parametrização municipal do serviço (com cache na API).
 */
final class FiscalNfseSdkTaxReferenceMunicipalParameterGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/municipal-parameters';

    public function execute(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto $input): FiscalNfseSdkTaxReferenceMunicipalParameterResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkTaxReferenceMunicipalParameterResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($input->toPayload())->get();

        return $this->toResult(FiscalNfseSdkTaxReferenceMunicipalParameterResultDto::class, $response, static fn (mixed $data): array => ['parameter' => $data]);
    }
}
