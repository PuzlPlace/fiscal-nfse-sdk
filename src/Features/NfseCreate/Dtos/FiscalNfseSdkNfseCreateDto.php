<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseFinNfseEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndDestEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTotTribModeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpImunidadeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpRetIssqnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpRetPisCofinsEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpSuspEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTribIssqnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Payload do `POST /api/fiscal/nfses`: raiz = colunas de `nfses` que o integrador informa; cada
 * grupo filho com o nome da tabela (objeto 1:1, lista 1:N).
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCreateDto extends FiscalNfseSdkInputDto
{
    /** `public_id` do prestador (emitente). */
    #[PzRequired, PzLength(min: 26, max: 26), PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    /**
     * Referência de negócio OBRIGATÓRIA enviada pelo integrador (id do pedido/OS/contrato no ERP,
     * UUID...). Chave de idempotência PERMANENTE da emissão: mesma reference → mesma nota. Consultável
     * em GET /api/fiscal/nfses?reference=.
     */
    #[PzRequired, PzMatches('/^[A-Za-z0-9._:\\/-]{1,64}$/'), PzLength(max: 64)]
    public ?string $reference = null;

    /** Identificador técnico da origem no ERP. */
    #[PzLength(max: 64)]
    public ?string $external_id = null;

    /** [tpAmb] 1=Produção; 2=Homologação. Sem default de propósito (evita produção por engano). */
    #[PzRequired]
    public ?FiscalNfseSdkTpAmbEnum $tp_amb = null;

    /**
     * [serie] 1..5 dígitos; faixa conforme o tipo de emissor (E0010). NT 009:
     * [0-9]{1,4}|[0-8][0-9]{4}. reservada na criação (PENDING).
     */
    #[PzRequired, PzMin(1), PzMax(99999)]
    public ?int $serie = null;

    /**
     * [nDPS] 1..15 dígitos. reservado na criação (PENDING); o reenvio corrigido de REJECTED reusa o
     * mesmo número na mesma linha.
     */
    #[PzMin(1), PzMax(999999999999999)]
    public ?int $n_dps = null;

    /** [dCompet] Competência (início da prestação), no fuso da UF do prestador; <= dhEmi (E0015). */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_compet = null;

    /**
     * [finNFSe] 0=Regular; 1=Ajuste de crédito; 2=Ajuste de débito (1/2 só NT 009). Em produção fica
     * em IBSCBS.
     */
    #[PzIn(['0'])]
    public ?FiscalNfseSdkNfseFinNfseEnum $fin_nfse = null;

    /** [indDest] 0=Destinatário é o tomador; 1=Destinatário diferente (exige parte RECIPIENT). */
    public ?FiscalNfseSdkNfseIndDestEnum $ind_dest = null;

    /** [locPrest/cLocPrestacao] IBGE; 0000000 = águas marítimas. Excludente com c_pais_prestacao. */
    #[PzLength(min: 7, max: 7)]
    public ?string $c_loc_prestacao = null;

    /** [locPrest/cPaisPrestacao] ISO2 quando prestado no exterior. Excludente com c_loc_prestacao. */
    #[PzLength(min: 2, max: 2)]
    public ?string $c_pais_prestacao = null;

    /** [cTribNac] Código de tributação nacional (tabela oficial). */
    #[PzRequired, PzLength(min: 6, max: 6), PzMatches('/^[0-9]{6}$/')]
    public ?string $c_trib_nac = null;

    /** [cTribMun] Código municipal (só se o município exige; ignorado para MEI). */
    #[PzLength(min: 3, max: 3)]
    public ?string $c_trib_mun = null;

    /** [cNBS] NBS; necessário com IBSCBS e comExt. */
    #[PzLength(min: 9, max: 9)]
    public ?string $c_nbs = null;

    /** [cIntContrib] Código interno (alfanumérico). */
    #[PzLength(max: 20)]
    public ?string $c_int_contrib = null;

    /** [xDescServ] Descrição completa (aceita quebra de linha). */
    #[PzRequired, PzLength(max: 2000)]
    public ?string $x_desc_serv = null;

    /** [infoCompl/idDocTec] ART, RRT, DRT... */
    #[PzLength(max: 40)]
    public ?string $id_doc_tec = null;

    /** [infoCompl/docRef] Contrato/nota/documento de referência. */
    #[PzLength(max: 255)]
    public ?string $doc_ref = null;

    /** [infoCompl/xPed] Pedido/OS/projeto do tomador (B2B). */
    #[PzLength(max: 60)]
    public ?string $x_ped = null;

    /** [infoCompl/xInfComp] Informações complementares. */
    #[PzLength(max: 2000)]
    public ?string $x_inf_comp = null;

    /**
     * [vServPrest/vReceb] Valor recebido pelo intermediário.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_receb = null;

    /**
     * [vServPrest/vServ] No 99.03: pCopropriedade x vTotOper.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_serv = null;

    /**
     * [vDescCondIncond/vDescIncond]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_desc_incond = null;

    /**
     * [vDescCondIncond/vDescCond]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_desc_cond = null;

    /**
     * [vAjusteBC/pAjusteBCISSQN]. Excludente com v_ajuste_bc_issqn.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_ajuste_bc_issqn = null;

    /**
     * [vAjusteBC/vAjusteBCISSQN].
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ajuste_bc_issqn = null;

    /**
     * [vAjusteBC/vAjusteBCIBSCBSComExt] NT 009, aceita sinal.
     *
     * Decimal (aceita negativo): aceita int, float ou string (`"10.5"`) — vai à API como string com
     * até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2, signed: true)]
    public int|float|string|null $v_ajuste_bc_ibs_cbs_com_ext = null;

    /** [tribISSQN] 1=Tributável; 2=Imunidade; 3=Exportação; 4=Não incidência. */
    public ?FiscalNfseSdkNfseTribIssqnEnum $trib_issqn = null;

    /** [cPaisResult] País do resultado (exportação). */
    #[PzLength(min: 2, max: 2)]
    public ?string $c_pais_result = null;

    /**
     * [tpImunidade] CF art. 150 VI: 1 a; 2 b templos; 3 c partidos/sindicatos/educação/assistência; 4
     * d livros; 5 e fonogramas; 0 não informado.
     */
    public ?FiscalNfseSdkNfseTpImunidadeEnum $tp_imunidade = null;

    /** [exigSusp/tpSusp] 1=Decisão judicial; 2=Processo administrativo. */
    public ?FiscalNfseSdkNfseTpSuspEnum $exig_susp_tp_susp = null;

    /** [exigSusp/nProcesso] 30 dígitos. */
    #[PzLength(min: 30, max: 30)]
    public ?string $exig_susp_n_processo = null;

    /** [BM/nBM] Benefício municipal. */
    #[PzLength(min: 14, max: 14)]
    public ?string $bm_n_bm = null;

    /**
     * [BM/vRedBCBM] Excludente com bm_p_red_bc_bm.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $bm_v_red_bc_bm = null;

    /**
     * [BM/pRedBCBM]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $bm_p_red_bc_bm = null;

    /**
     * [tpRetISSQN] 1=Não retido; 2=Retido pelo tomador; 3=Retido pelo intermediário. Só pode ser <> 1
     * com trib_issqn = 1.
     */
    public ?FiscalNfseSdkNfseTpRetIssqnEnum $tp_ret_issqn = null;

    /**
     * [pAliq] Só quando o município de incidência não parametrizou; máx. 5% (E0595).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_aliq = null;

    /** [piscofins/CST] 00..99 (NT 007). NULL = grupo piscofins omitido. */
    #[PzLength(min: 2, max: 2)]
    public ?string $pis_cofins_cst = null;

    /**
     * [vBCPisCofins] Apuração própria.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_bc_pis_cofins = null;

    /**
     * [pAliqPis]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_aliq_pis = null;

    /**
     * [pAliqCofins]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_aliq_cofins = null;

    /**
     * [vPis] Débito próprio (não é retenção).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_pis = null;

    /**
     * [vCofins] Débito próprio.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_cofins = null;

    /**
     * [tpRetPisCofins] 0 nada retido; 3 PIS/COFINS/CSLL; 4 PIS/COFINS; 5..9 combinações; 1/2 legados
     * (até IBSCBS obrigatório).
     */
    public ?FiscalNfseSdkNfseTpRetPisCofinsEnum $tp_ret_pis_cofins = null;

    /**
     * [vRetCP] INSS retido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ret_cp = null;

    /**
     * [vRetIRRF]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ret_irrf = null;

    /**
     * [vRetCSLL] Desde a NT 007: SOMA das retenções PIS+COFINS+CSLL indicadas em tpRetPisCofins.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ret_csll = null;

    /** Qual CHOICE de totTrib vai no XML. */
    public ?FiscalNfseSdkNfseTotTribModeEnum $tot_trib_mode = null;

    /**
     * [vTotTrib/vTotTribFed]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_tot_trib_fed = null;

    /**
     * [vTotTrib/vTotTribEst]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_tot_trib_est = null;

    /**
     * [vTotTrib/vTotTribMun]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_tot_trib_mun = null;

    /**
     * [pTotTrib/pTotTribFed]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_tot_trib_fed = null;

    /**
     * [pTotTrib/pTotTribEst]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_tot_trib_est = null;

    /**
     * [pTotTrib/pTotTribMun]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_tot_trib_mun = null;

    /**
     * [pTotTribSN]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(3, 2)]
    public int|float|string|null $p_tot_trib_sn = null;

    public ?FiscalNfseSdkNfseForeignTradeCreateDto $nfse_foreign_trade = null;

    public ?FiscalNfseSdkNfseConstructionCreateDto $nfse_construction = null;

    public ?FiscalNfseSdkNfseEventActivityCreateDto $nfse_event_activity = null;

    public ?FiscalNfseSdkNfseIbsCbsCreateDto $nfse_ibs_cbs = null;

    /** @var array<int, FiscalNfseSdkNfseItemCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseItemCreateDto::class), PzMax(1000)]
    public array $nfse_items = [];

    /** @var array<int, FiscalNfseSdkNfsePartyCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfsePartyCreateDto::class), PzMax(3)]
    public array $nfse_parties = [];

    /** @var array<int, FiscalNfseSdkNfseOrderItemCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseOrderItemCreateDto::class), PzMax(99)]
    public array $nfse_order_items = [];

    /** @var array<int, FiscalNfseSdkNfseBcAdjustmentDocumentCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseBcAdjustmentDocumentCreateDto::class), PzMax(1000)]
    public array $nfse_bc_adjustment_documents = [];

    /** @var array<int, FiscalNfseSdkNfseReferencedDocumentCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseReferencedDocumentCreateDto::class), PzMax(99)]
    public array $nfse_referenced_documents = [];

    /** @var array<int, FiscalNfseSdkNfseRealEstateUnitCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseRealEstateUnitCreateDto::class), PzMax(99)]
    public array $nfse_real_estate_units = [];

    /** @var array<int, FiscalNfseSdkNfseMovableAssetCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseMovableAssetCreateDto::class), PzMax(1000)]
    public array $nfse_movable_assets = [];

    /** @var array<int, FiscalNfseSdkNfseCondominiumChargeCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumChargeCreateDto::class), PzMax(20)]
    public array $nfse_condominium_charges = [];

    /** @var array<int, FiscalNfseSdkNfseCondominiumDiscountCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumDiscountCreateDto::class), PzMax(10)]
    public array $nfse_condominium_discounts = [];
}
