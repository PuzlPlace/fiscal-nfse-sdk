<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfse_real_estate_units` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseRealEstateUnitViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseRealEstateUnitViewDto extends FiscalNfseSdkDto
{
    /** 1..99 (gUnidImob). Em produção só a 1ª vira IBSCBS/imovel. */
    public ?int $sequence = null;

    /** [inscImobFisc] */
    public ?string $insc_imob_fisc = null;

    /** [cCIB] (CHOICE 1). */
    public ?string $c_cib = null;

    /** [end/CEP] (CHOICE 2). */
    public ?string $cep = null;

    /** [end/endExt/cEndPost] só no leiaute de produção. */
    public ?string $c_end_post = null;

    /** [end/endExt/xCidade] */
    public ?string $x_cidade = null;

    /** [end/endExt/xEstProvReg] */
    public ?string $x_est_prov_reg = null;

    /** [end/xLgr] */
    public ?string $x_lgr = null;

    /** [end/nro] */
    public ?string $nro = null;

    /** [end/xCpl] */
    public ?string $x_cpl = null;

    /** [end/xBairro] */
    public ?string $x_bairro = null;

    /** @var array<int, FiscalNfseSdkNfseRealEstateUnitAdjustmentViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseRealEstateUnitAdjustmentViewDto::class)]
    public array $nfse_real_estate_unit_adjustments = [];
}
