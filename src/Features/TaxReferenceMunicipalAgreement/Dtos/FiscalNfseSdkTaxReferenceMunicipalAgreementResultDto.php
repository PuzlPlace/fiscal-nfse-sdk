<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;

/**
 * Resultado de `taxReferenceMunicipalAgreement()`. Falha do ADN não vira erro: volta a cópia em
 * cache (`stale`) ou `available = false`.
 */
final class FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkTaxReferenceMunicipalAgreementViewDto $agreement = null;
}
