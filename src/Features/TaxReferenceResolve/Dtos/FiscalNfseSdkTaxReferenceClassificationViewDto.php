<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * cClassTrib do item com os indicadores de grupo (do cClassTrib e do CST).
 *
 * Espelho de `DatasetResolveClassificationDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceClassificationViewDto extends FiscalNfseSdkDto
{
    public ?string $c_class_trib = null;

    public ?string $cst = null;

    public ?string $name = null;

    public ?float $p_red_ibs = null;

    public ?float $p_red_cbs = null;

    public ?bool $ind_g_trib_regular = null;

    public ?bool $ind_g_cred_pres_oper = null;

    public ?bool $ind_g_mono = null;

    public ?bool $ind_g_red = null;

    public ?bool $ind_g_dif = null;
}
