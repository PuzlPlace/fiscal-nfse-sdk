<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Parâmetros da lei vigentes na data do item: redutor de compras governamentais, retenções
 * federais, limites do ISS e início do IBS/CBS na NFS-e e no Simples (`AAAA-MM-DD`).
 *
 * Espelho de `DatasetResolveParametersDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceParametersViewDto extends FiscalNfseSdkDto
{
    public ?float $gov_purchase_reducer = null;

    public ?string $simples_ibs_cbs_from = null;

    /** @var array<int|string, mixed> */
    public array $withholding = [];

    /** @var array<int|string, mixed> */
    public array $iss_rate_limits = [];

    public ?string $nfse_ibs_cbs_required_from = null;

    public ?string $nfse_simples_ibs_cbs_required_from = null;
}
