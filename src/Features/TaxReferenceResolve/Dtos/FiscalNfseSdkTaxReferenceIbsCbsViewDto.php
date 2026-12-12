<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * IBS/CBS do item: alíquotas da União, da UF e do município de destino, e a classificação
 * tributária.
 *
 * Espelho de `DatasetResolveIbsCbsDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceIbsCbsViewDto extends FiscalNfseSdkDto
{
    public ?float $cbs_rate = null;

    public ?float $ibs_uf_rate = null;

    public ?float $ibs_mun_rate = null;

    public ?bool $is_simulated = null;

    public ?FiscalNfseSdkTaxReferenceClassificationViewDto $classification = null;
}
