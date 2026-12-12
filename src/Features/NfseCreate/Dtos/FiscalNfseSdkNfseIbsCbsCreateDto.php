<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndDoacaoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndFinalEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndZfmalcEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpEnteGovEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpOperEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_ibs_cbs` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Grupo `IBSCBS` declarado na DPS. Os valores calculados pela Sefin (`v_bc`, aliquotas efetivas,
 * `v_ibs_*`, `v_cbs`...) nao entram no payload.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseIbsCbsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseIbsCbsCreateDto extends FiscalNfseSdkInputDto
{
    /** [indFinal] Uso ou consumo pessoal (art. 57 LC 214). */
    public ?FiscalNfseSdkNfseIndFinalEnum $ind_final = null;

    /** [cIndOp] Indicador da operação (tabela oficial); define o local da operação. */
    #[PzLength(min: 6, max: 6)]
    public ?string $c_ind_op = null;

    /** [indZFMALC] NT 007: CBS zero ZFM/ALC (arts. 451/466). */
    public ?FiscalNfseSdkNfseIndZfmalcEnum $ind_zfmalc = null;

    /**
     * [tpOper] Ente governamental/imóvel: 1 Fornec. c/ pgto posterior; 2 Receb. c/ fornec. realizado;
     * 3 Fornec. c/ pgto realizado; 4 Receb. c/ fornec. posterior; 5 Concomitantes.
     */
    public ?FiscalNfseSdkNfseTpOperEnum $tp_oper = null;

    /** [tpEnteGov] 1 União; 2 Estado; 3 DF; 4 Município (gera pRedutor). */
    public ?FiscalNfseSdkNfseTpEnteGovEnum $tp_ente_gov = null;

    /** [indDoacao] NT 009: operação de doação. */
    public ?FiscalNfseSdkNfseIndDoacaoEnum $ind_doacao = null;

    /** [valores/trib/CST] (produção: dentro de gIBSCBS). */
    #[PzRequired, PzLength(min: 3, max: 3), PzMatches('/^[0-9]{3}$/')]
    public ?string $cst = null;

    /** [valores/trib/cClassTrib] Classificação tributária (tabela oficial). */
    #[PzRequired, PzLength(min: 6, max: 6), PzMatches('/^[0-9]{6}$/')]
    public ?string $c_class_trib = null;

    /** [gIBSCBS/cCredPres] */
    #[PzLength(min: 2, max: 2)]
    public ?string $c_cred_pres = null;

    /** [gTribRegular/CSTReg] */
    #[PzLength(min: 3, max: 3)]
    public ?string $cst_reg = null;

    /** [gTribRegular/cClassTribReg] */
    #[PzLength(min: 6, max: 6)]
    public ?string $c_class_trib_reg = null;

    /**
     * [gDif/pDifUF]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_dif_uf = null;

    /**
     * [gDif/pDifMun]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_dif_mun = null;

    /**
     * [gDif/pDifCBS]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_dif_cbs = null;

    /**
     * [gEstornoCred/vIBSEstCred] NT 009.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $estorno_v_ibs = null;

    /**
     * [gEstornoCred/vCBSEstCred]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $estorno_v_cbs = null;

    /** [imovel/cMun] NT 009/PR. Linha em nfse_real_estate_units = grupo imovel presente. */
    #[PzLength(min: 7, max: 7)]
    public ?string $imovel_c_mun = null;

    /**
     * [imovel/gLocacao/pCopropriedade] (100 se único locador).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $loc_p_copropriedade = null;

    /**
     * [gLocacao/vTotOper]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $loc_v_tot_oper = null;

    /**
     * [gLocacao/vDescIncondTot]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $loc_v_desc_incond_tot = null;

    /**
     * [gLocacao/vDescCondTot]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $loc_v_desc_cond_tot = null;

    /** [gLocacao/dVencOrig] */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $loc_d_venc_orig = null;

    /** [condominios/dVencOrig] NT 009 (99.05.01). Presente = grupo condominios. */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $cond_d_venc_orig = null;
}
