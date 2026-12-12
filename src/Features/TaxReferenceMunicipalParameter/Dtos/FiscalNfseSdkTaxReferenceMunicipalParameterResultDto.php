<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;

/**
 * Resultado de `taxReferenceMunicipalParameter()`. Falha da Sefin não vira erro: volta a cópia
 * em cache (`stale`) ou `available = false` com `agreement = unknown`.
 */
final class FiscalNfseSdkTaxReferenceMunicipalParameterResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkTaxReferenceMunicipalParameterViewDto $parameter = null;
}
