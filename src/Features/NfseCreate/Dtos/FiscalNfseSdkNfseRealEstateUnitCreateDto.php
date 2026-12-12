<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;

/**
 * Grupo `nfse_real_estate_units` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Unidade imobiliaria (`imovel/gUnidImob`); `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseRealEstateUnitCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseRealEstateUnitCreateDto extends FiscalNfseSdkInputDto
{
    /** [inscImobFisc] */
    #[PzLength(max: 30)]
    public ?string $insc_imob_fisc = null;

    /** [cCIB] (CHOICE 1). */
    #[PzLength(min: 8, max: 8)]
    public ?string $c_cib = null;

    /** [end/CEP] (CHOICE 2). */
    #[PzLength(min: 8, max: 8), PzMatches('/^[0-9]{8}$/')]
    public ?string $cep = null;

    /** [end/endExt/cEndPost] só no leiaute de produção. */
    #[PzLength(max: 11)]
    public ?string $c_end_post = null;

    /** [end/endExt/xCidade] */
    #[PzLength(max: 60)]
    public ?string $x_cidade = null;

    /** [end/endExt/xEstProvReg] */
    #[PzLength(max: 60)]
    public ?string $x_est_prov_reg = null;

    /** [end/xLgr] */
    #[PzLength(max: 255)]
    public ?string $x_lgr = null;

    /** [end/nro] */
    #[PzLength(max: 60)]
    public ?string $nro = null;

    /** [end/xCpl] */
    #[PzLength(max: 156)]
    public ?string $x_cpl = null;

    /** [end/xBairro] */
    #[PzLength(max: 60)]
    public ?string $x_bairro = null;

    /** @var array<int, FiscalNfseSdkNfseRealEstateUnitAdjustmentCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseRealEstateUnitAdjustmentCreateDto::class), PzMax(10)]
    public array $nfse_real_estate_unit_adjustments = [];
}
