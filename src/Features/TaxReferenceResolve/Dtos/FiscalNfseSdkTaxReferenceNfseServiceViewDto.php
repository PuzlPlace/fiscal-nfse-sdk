<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Serviço da Lista Nacional da NFS-e (`c_trib_nac`) vigente na data do item. `incidence`: `EP`,
 * `LP`, `ET` ou `null`.
 *
 * Espelho de `DatasetResolveNfseServiceDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceNfseServiceViewDto extends FiscalNfseSdkDto
{
    public ?string $c_trib_nac = null;

    public ?string $item = null;

    public ?string $subitem = null;

    public ?string $split = null;

    public ?string $description = null;

    public ?string $incidence = null;

    public ?bool $requires_construction = null;

    public ?bool $requires_event = null;

    public ?bool $pj_taker_responsible = null;
}
