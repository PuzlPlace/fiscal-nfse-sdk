<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Resultado de um item de `taxReferenceResolve()`, na mesma ordem e com a mesma `key` do pedido.
 *
 * Espelho de `DatasetResolveItemResultDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceResolveItemViewDto extends FiscalNfseSdkDto
{
    public ?string $key = null;

    public ?FiscalNfseSdkTaxReferenceIbsCbsViewDto $ibs_cbs = null;

    public ?FiscalNfseSdkTaxReferenceNfseServiceViewDto $nfse_service = null;

    /** @var array<int|string, mixed> */
    public array $nfse_correlations = [];

    public ?FiscalNfseSdkTaxReferenceParametersViewDto $parameters = null;

    /** @var array<int|string, mixed> */
    public array $warnings = [];
}
