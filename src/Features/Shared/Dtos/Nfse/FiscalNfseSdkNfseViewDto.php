<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerOpSimpNacEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegApTribSnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegEspTribEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseAmbGerEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCMotivoEmisTiEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseFinNfseEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndDestEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProcEmiEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseRegApIbsCbsSnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseSubstCMotivoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTotTribModeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpBmEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpEmisEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpEmitEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpImunidadeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpRetIssqnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpRetPisCofinsEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpSuspEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTribIssqnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Representacao de UMA NFS-e na resposta (GET, POST, demais operacoes e `data` dos webhooks
 * `nfse.*`): colunas de `nfses` na raiz e cada filha com o nome da tabela (objeto no 1:1, lista no
 * 1:N, netos dentro dos filhos), mais os blocos derivados (`provider_result`, `substitutes`/
 * `substituted_by`, `attention`, `links`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseViewDto extends FiscalNfseSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** `public_id` do prestador (emitente). */
    public ?string $issuer_id = null;

    /**
     * Referência de negócio OBRIGATÓRIA enviada pelo integrador (id do pedido/OS/contrato no ERP,
     * UUID...). Chave de idempotência PERMANENTE da emissão: mesma reference → mesma nota. Consultável
     * em GET /api/fiscal/nfses?reference=.
     */
    public ?string $reference = null;

    /** Identificador técnico da origem no ERP. */
    public ?string $external_id = null;

    /**
     * PENDING (numerada, aguardando o envio) → SIGNED (bytes assinados; reenvio usa os mesmos) → SENT
     * → IN_QUERY (NO_RESPONSE: pode ter sido processada; a API consulta de novo) → AUTHORIZED |
     * REJECTED | DISCARDED. REJECTED → PENDING (reenvio corrigido). AUTHORIZED → CANCELED |
     * SUBSTITUTED | BLOCKED; BLOCKED → AUTHORIZED (desbloqueio 305103).
     *
     * Valor de FiscalNfseSdkNfseStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /** Última mensagem de erro (comunicação/validação/rejeição) para exibição rápida. */
    public ?string $last_error = null;

    /** Quando a DPS foi assinada (UTC). */
    public ?string $signed_at = null;

    /** Primeira transmissão à Sefin (UTC). */
    public ?string $sent_at = null;

    /** Quando o desfecho autorizado foi registrado (UTC). */
    public ?string $authorized_at = null;

    /** Registro do evento de cancelamento (UTC). */
    public ?string $canceled_at = null;

    /** Perfil do leiaute usado para montar o XML (v1.02-20261208). */
    public ?string $layout_version = null;

    /** [infDPS/@Id] DPS + cMun(7) + tpInsc(1) + inscrição(14) + serie(5) + nDPS(15). */
    public ?string $dps_id = null;

    /**
     * [tpAmb] 1=Produção; 2=Homologação. Sem default de propósito (evita produção por engano).
     *
     * Valor de FiscalNfseSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /**
     * Provedor da nota (copiado do emitente na criacao).
     *
     * Valor de FiscalNfseSdkNfseProviderEnum; use `providerEnum()`.
     */
    public ?string $provider = null;

    /** [infDPS/dhEmi] Emissao da DPS em UTC `Y-m-d\TH:i:s\Z` (no XML vai a hora local). */
    public ?string $dh_emi = null;

    /** [verAplic] */
    public ?string $ver_aplic = null;

    /**
     * [serie] 1..5 dígitos; faixa conforme o tipo de emissor (E0010). NT 009:
     * [0-9]{1,4}|[0-8][0-9]{4}. reservada na criação (PENDING).
     */
    public ?int $serie = null;

    /**
     * [nDPS] 1..15 dígitos. reservado na criação (PENDING); o reenvio corrigido de REJECTED reusa o
     * mesmo número na mesma linha.
     */
    public ?int $n_dps = null;

    /** [dCompet] Competência (início da prestação), no fuso da UF do prestador; <= dhEmi (E0015). */
    public ?string $d_compet = null;

    /**
     * [tpEmit] 1=Prestador; 2=Tomador; 3=Intermediário.
     *
     * Valor de FiscalNfseSdkNfseTpEmitEnum; use `tpEmitEnum()`.
     */
    public ?string $tp_emit = null;

    /**
     * [cMotivoEmisTI] tpEmit 2/3: 1=Importação; 2=Obrigado por lei municipal; 3=Recusa do prestador;
     * 4=Rejeitou a NFS-e do prestador.
     *
     * Valor de FiscalNfseSdkNfseCMotivoEmisTiEnum; use `cMotivoEmisTiEnum()`.
     */
    public ?string $c_motivo_emis_ti = null;

    /** [chNFSeRej] Chave da NFS-e rejeitada pelo tomador/intermediário (motivo 4). */
    public ?string $ch_nfse_rej = null;

    /** [cLocEmi] IBGE do município emissor (domicílio do emitente). */
    public ?string $c_loc_emi = null;

    /**
     * [finNFSe] 0=Regular; 1=Ajuste de crédito; 2=Ajuste de débito (1/2 só NT 009). Em produção fica
     * em IBSCBS.
     *
     * Valor de FiscalNfseSdkNfseFinNfseEnum; use `finNfseEnum()`.
     */
    public ?string $fin_nfse = null;

    /**
     * [tpNFSeDebito] NT 009, finNFSe=2: 01 Transf. créditos cooperativas; 02 Anulação crédito saídas
     * imunes/isentas; 03 Débitos não processados; 04 Multa e juros; 05 Transf. crédito sucessão; 06
     * Pagamento antecipado.
     */
    public ?string $tp_nfse_debito = null;

    /** [tpNFSeCredito] NT 009, finNFSe=1: 01 Multa e juros; 05 Transf. crédito sucessão. */
    public ?string $tp_nfse_credito = null;

    /** [subst/chSubstda] Chave da NFS-e substituída. */
    public ?string $subst_ch_substda = null;

    /**
     * [subst/cMotivo] 01 Desenquadramento SN; 02 Enquadramento SN; 03 Inclusão retroativa
     * imunidade/isenção; 04 Exclusão retroativa; 05 Rejeição pelo tomador/intermediário; 99 Outros.
     *
     * Valor de FiscalNfseSdkNfseSubstCMotivoEnum; use `substCMotivoEnum()`.
     */
    public ?string $subst_c_motivo = null;

    /** [subst/xMotivo] 15..255. */
    public ?string $subst_x_motivo = null;

    /**
     * [opSimpNac] 1=Não optante; 2=MEI; 3=ME/EPP. Deve bater com o cadastro do SN na competência
     * (E0160).
     *
     * Valor de FiscalNfseSdkIssuerOpSimpNacEnum; use `opSimpNacEnum()`.
     */
    public ?string $op_simp_nac = null;

    /**
     * [regApTribSN] Só opSimpNac=3 (E0162).
     *
     * Valor de FiscalNfseSdkIssuerRegApTribSnEnum; use `regApTribSnEnum()`.
     */
    public ?string $reg_ap_trib_sn = null;

    /**
     * [regApIBSCBSSN] NT 009.
     *
     * Valor de FiscalNfseSdkNfseRegApIbsCbsSnEnum; use `regApIbsCbsSnEnum()`.
     */
    public ?string $reg_ap_ibs_cbs_sn = null;

    /**
     * [regEspTrib] 0 Nenhum; 1 Cooperativa; 2 Estimativa; 3 ME municipal; 4 Notário/registrador; 5
     * Autônomo; 6 Sociedade de profissionais; 9 Outros.
     *
     * Valor de FiscalNfseSdkIssuerRegEspTribEnum; use `regEspTribEnum()`.
     */
    public ?string $reg_esp_trib = null;

    /**
     * [indDest] 0=Destinatário é o tomador; 1=Destinatário diferente (exige parte RECIPIENT).
     *
     * Valor de FiscalNfseSdkNfseIndDestEnum; use `indDestEnum()`.
     */
    public ?string $ind_dest = null;

    /** [locPrest/cLocPrestacao] IBGE; 0000000 = águas marítimas. Excludente com c_pais_prestacao. */
    public ?string $c_loc_prestacao = null;

    /** [locPrest/cPaisPrestacao] ISO2 quando prestado no exterior. Excludente com c_loc_prestacao. */
    public ?string $c_pais_prestacao = null;

    /** [cTribNac] Código de tributação nacional (tabela oficial). */
    public ?string $c_trib_nac = null;

    /** [cTribMun] Código municipal (só se o município exige; ignorado para MEI). */
    public ?string $c_trib_mun = null;

    /** [cNBS] NBS; necessário com IBSCBS e comExt. */
    public ?string $c_nbs = null;

    /** [cAtvSN] NT 009: 07..14, 90 (anexo/atividade do Simples). */
    public ?string $c_atv_sn = null;

    /** [cIntContrib] Código interno (alfanumérico). */
    public ?string $c_int_contrib = null;

    /** [xDescServ] Descrição completa (aceita quebra de linha). */
    public ?string $x_desc_serv = null;

    /** [infoCompl/idDocTec] ART, RRT, DRT... */
    public ?string $id_doc_tec = null;

    /** [infoCompl/docRef] Contrato/nota/documento de referência. */
    public ?string $doc_ref = null;

    /** [infoCompl/xPed] Pedido/OS/projeto do tomador (B2B). */
    public ?string $x_ped = null;

    /** [infoCompl/xInfComp] Informações complementares. */
    public ?string $x_inf_comp = null;

    /** [vServPrest/vReceb] Valor recebido pelo intermediário. */
    public ?string $v_receb = null;

    /** [vServPrest/vServ] No 99.03: pCopropriedade x vTotOper. */
    public ?string $v_serv = null;

    /** [vDescCondIncond/vDescIncond] */
    public ?string $v_desc_incond = null;

    /** [vDescCondIncond/vDescCond] */
    public ?string $v_desc_cond = null;

    /** [vAjusteBC/pAjusteBCISSQN]. Excludente com v_ajuste_bc_issqn. */
    public ?string $p_ajuste_bc_issqn = null;

    /** [vAjusteBC/vAjusteBCISSQN]. */
    public ?string $v_ajuste_bc_issqn = null;

    /** [vAjusteBC/vAjusteBCIBSCBSComExt] NT 009, aceita sinal. */
    public ?string $v_ajuste_bc_ibs_cbs_com_ext = null;

    /**
     * [tribISSQN] 1=Tributável; 2=Imunidade; 3=Exportação; 4=Não incidência.
     *
     * Valor de FiscalNfseSdkNfseTribIssqnEnum; use `tribIssqnEnum()`.
     */
    public ?string $trib_issqn = null;

    /** [cPaisResult] País do resultado (exportação). */
    public ?string $c_pais_result = null;

    /**
     * [tpImunidade] CF art. 150 VI: 1 a; 2 b templos; 3 c partidos/sindicatos/educação/assistência; 4
     * d livros; 5 e fonogramas; 0 não informado.
     *
     * Valor de FiscalNfseSdkNfseTpImunidadeEnum; use `tpImunidadeEnum()`.
     */
    public ?string $tp_imunidade = null;

    /**
     * [exigSusp/tpSusp] 1=Decisão judicial; 2=Processo administrativo.
     *
     * Valor de FiscalNfseSdkNfseTpSuspEnum; use `exigSuspTpSuspEnum()`.
     */
    public ?string $exig_susp_tp_susp = null;

    /** [exigSusp/nProcesso] 30 dígitos. */
    public ?string $exig_susp_n_processo = null;

    /** [BM/nBM] Benefício municipal. */
    public ?string $bm_n_bm = null;

    /** [BM/vRedBCBM] Excludente com bm_p_red_bc_bm. */
    public ?string $bm_v_red_bc_bm = null;

    /** [BM/pRedBCBM] */
    public ?string $bm_p_red_bc_bm = null;

    /**
     * [tpRetISSQN] 1=Não retido; 2=Retido pelo tomador; 3=Retido pelo intermediário. Só pode ser <> 1
     * com trib_issqn = 1.
     *
     * Valor de FiscalNfseSdkNfseTpRetIssqnEnum; use `tpRetIssqnEnum()`.
     */
    public ?string $tp_ret_issqn = null;

    /** [pAliq] Só quando o município de incidência não parametrizou; máx. 5% (E0595). */
    public ?string $p_aliq = null;

    /** [piscofins/CST] 00..99 (NT 007). NULL = grupo piscofins omitido. */
    public ?string $pis_cofins_cst = null;

    /** [vBCPisCofins] Apuração própria. */
    public ?string $v_bc_pis_cofins = null;

    /** [pAliqPis] */
    public ?string $p_aliq_pis = null;

    /** [pAliqCofins] */
    public ?string $p_aliq_cofins = null;

    /** [vPis] Débito próprio (não é retenção). */
    public ?string $v_pis = null;

    /** [vCofins] Débito próprio. */
    public ?string $v_cofins = null;

    /**
     * [tpRetPisCofins] 0 nada retido; 3 PIS/COFINS/CSLL; 4 PIS/COFINS; 5..9 combinações; 1/2 legados
     * (até IBSCBS obrigatório).
     *
     * Valor de FiscalNfseSdkNfseTpRetPisCofinsEnum; use `tpRetPisCofinsEnum()`.
     */
    public ?string $tp_ret_pis_cofins = null;

    /** [vRetCP] INSS retido. */
    public ?string $v_ret_cp = null;

    /** [vRetIRRF] */
    public ?string $v_ret_irrf = null;

    /** [vRetCSLL] Desde a NT 007: SOMA das retenções PIS+COFINS+CSLL indicadas em tpRetPisCofins. */
    public ?string $v_ret_csll = null;

    /**
     * Qual CHOICE de totTrib vai no XML.
     *
     * Valor de FiscalNfseSdkNfseTotTribModeEnum; use `totTribModeEnum()`.
     */
    public ?string $tot_trib_mode = null;

    /** [vTotTrib/vTotTribFed] */
    public ?string $v_tot_trib_fed = null;

    /** [vTotTrib/vTotTribEst] */
    public ?string $v_tot_trib_est = null;

    /** [vTotTrib/vTotTribMun] */
    public ?string $v_tot_trib_mun = null;

    /** [pTotTrib/pTotTribFed] */
    public ?string $p_tot_trib_fed = null;

    /** [pTotTrib/pTotTribEst] */
    public ?string $p_tot_trib_est = null;

    /** [pTotTrib/pTotTribMun] */
    public ?string $p_tot_trib_mun = null;

    /** [pTotTribSN] */
    public ?string $p_tot_trib_sn = null;

    /**
     * Chave (50): cMun(7)+ambGer(1)+tpInsc(1)+inscrição(14)+nNFSe(13)+AAMM(4)+cNum(9)+DV(1).
     * infNFSe/@Id = NFS + chave.
     */
    public ?string $ch_nfse = null;

    /** [nNFSe] Sequencial gerado pela Sefin por emitente. */
    public ?int $n_nfse = null;

    /** [nDFSe] Sequencial do ambiente gerador. */
    public ?int $n_dfse = null;

    /** [cStat] 100 Gerada; 102 Decisão judicial/adm.; 103 Avulsa; 107 MEI. */
    public ?string $c_stat = null;

    /** [infNFSe/dhProc] Processamento na Sefin em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_proc = null;

    /**
     * Id da nota no provedor (agregador). NULL no Nacional. Casa webhook/polling do provedor com a
     * nota.
     */
    public ?string $provider_reference = null;

    /** Protocolo do lote no provedor municipal. NULL no Nacional. */
    public ?string $provider_protocol = null;

    /** Código de verificação do provedor municipal (ou do agregador, se houver). NULL no Nacional. */
    public ?string $provider_verification_code = null;

    /**
     * [ambGer] 1=Sistema próprio do município; 2=Sefin Nacional.
     *
     * Valor de FiscalNfseSdkNfseAmbGerEnum; use `ambGerEnum()`.
     */
    public ?string $amb_ger = null;

    /**
     * [tpEmis] 1=Modelo nacional; 2=Transcrita do leiaute municipal.
     *
     * Valor de FiscalNfseSdkNfseTpEmisEnum; use `tpEmisEnum()`.
     */
    public ?string $tp_emis = null;

    /**
     * [procEmi] 1=API do contribuinte; 2=Web; 3=App.
     *
     * Valor de FiscalNfseSdkNfseProcEmiEnum; use `procEmiEnum()`.
     */
    public ?string $proc_emi = null;

    /** [infNFSe/verAplic] */
    public ?string $ver_aplic_nfse = null;

    /** [cLocIncid] Município de incidência do ISSQN decidido pela Sefin. */
    public ?string $c_loc_incid = null;

    /** [valores/vCalcAjusteBCISSQN] (produção: vCalcDR). */
    public ?string $v_calc_ajuste_bc_issqn = null;

    /**
     * [valores/tpBM]
     *
     * Valor de FiscalNfseSdkNfseTpBmEnum; use `tpBmEnum()`.
     */
    public ?string $tp_bm = null;

    /** [valores/vCalcBM] */
    public ?string $v_calc_bm = null;

    /** [valores/vBC] BC do ISSQN. */
    public ?string $v_bc = null;

    /** [valores/pAliqAplic] */
    public ?string $p_aliq_aplic = null;

    /** [valores/vISSQN] */
    public ?string $v_issqn = null;

    /** [valores/vTotalRet] CP+IRRF+CSLL(+PIS/COFINS)+ISS retido. */
    public ?string $v_total_ret = null;

    /** [valores/vLiq] vServ - descontos - retenções. */
    public ?string $v_liq = null;

    /** [xOutInf] Texto da administração municipal. */
    public ?string $x_out_inf = null;

    public ?FiscalNfseSdkNfseForeignTradeViewDto $nfse_foreign_trade = null;

    public ?FiscalNfseSdkNfseConstructionViewDto $nfse_construction = null;

    public ?FiscalNfseSdkNfseEventActivityViewDto $nfse_event_activity = null;

    public ?FiscalNfseSdkNfseIbsCbsViewDto $nfse_ibs_cbs = null;

    /** @var array<int, FiscalNfseSdkNfsePartyViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfsePartyViewDto::class)]
    public array $nfse_parties = [];

    /** @var array<int, FiscalNfseSdkNfseOrderItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseOrderItemViewDto::class)]
    public array $nfse_order_items = [];

    /** @var array<int, FiscalNfseSdkNfseBcAdjustmentDocumentViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseBcAdjustmentDocumentViewDto::class)]
    public array $nfse_bc_adjustment_documents = [];

    /** @var array<int, FiscalNfseSdkNfseReferencedDocumentViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseReferencedDocumentViewDto::class)]
    public array $nfse_referenced_documents = [];

    /** @var array<int, FiscalNfseSdkNfseRealEstateUnitViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseRealEstateUnitViewDto::class)]
    public array $nfse_real_estate_units = [];

    /** @var array<int, FiscalNfseSdkNfseMovableAssetViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseMovableAssetViewDto::class)]
    public array $nfse_movable_assets = [];

    /** @var array<int, FiscalNfseSdkNfseCondominiumChargeViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumChargeViewDto::class)]
    public array $nfse_condominium_charges = [];

    /** @var array<int, FiscalNfseSdkNfseCondominiumDiscountViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumDiscountViewDto::class)]
    public array $nfse_condominium_discounts = [];

    /** @var array<int, FiscalNfseSdkNfsePaymentLinkViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfsePaymentLinkViewDto::class)]
    public array $nfse_payment_links = [];

    /** @var array<int, FiscalNfseSdkNfseItemViewDto>|null */
    #[PzDtoAttribute(FiscalNfseSdkNfseItemViewDto::class)]
    public ?array $nfse_items = null;

    /** @var array<int, FiscalNfseSdkNfseEventViewDto>|null */
    #[PzDtoAttribute(FiscalNfseSdkNfseEventViewDto::class)]
    public ?array $nfse_events = null;

    public ?FiscalNfseSdkNfseProviderResultViewDto $provider_result = null;

    /** Nota que esta substituiu (`subst/chSubstda`). */
    public ?FiscalNfseSdkNfseReferenceViewDto $substitutes = null;

    /** Nota que substituiu esta (evento 105102). */
    public ?FiscalNfseSdkNfseReferenceViewDto $substituted_by = null;

    public ?FiscalNfseSdkNfseAttentionViewDto $attention = null;

    public ?FiscalNfseSdkNfseLinksViewDto $links = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function statusEnum(): ?FiscalNfseSdkNfseStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkNfseStatusEnum::tryFrom($this->status);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }

    public function tpEmitEnum(): ?FiscalNfseSdkNfseTpEmitEnum
    {
        return $this->tp_emit === null ? null : FiscalNfseSdkNfseTpEmitEnum::tryFrom($this->tp_emit);
    }

    public function cMotivoEmisTiEnum(): ?FiscalNfseSdkNfseCMotivoEmisTiEnum
    {
        return $this->c_motivo_emis_ti === null ? null : FiscalNfseSdkNfseCMotivoEmisTiEnum::tryFrom($this->c_motivo_emis_ti);
    }

    public function finNfseEnum(): ?FiscalNfseSdkNfseFinNfseEnum
    {
        return $this->fin_nfse === null ? null : FiscalNfseSdkNfseFinNfseEnum::tryFrom($this->fin_nfse);
    }

    public function substCMotivoEnum(): ?FiscalNfseSdkNfseSubstCMotivoEnum
    {
        return $this->subst_c_motivo === null ? null : FiscalNfseSdkNfseSubstCMotivoEnum::tryFrom($this->subst_c_motivo);
    }

    public function opSimpNacEnum(): ?FiscalNfseSdkIssuerOpSimpNacEnum
    {
        return $this->op_simp_nac === null ? null : FiscalNfseSdkIssuerOpSimpNacEnum::tryFrom($this->op_simp_nac);
    }

    public function regApTribSnEnum(): ?FiscalNfseSdkIssuerRegApTribSnEnum
    {
        return $this->reg_ap_trib_sn === null ? null : FiscalNfseSdkIssuerRegApTribSnEnum::tryFrom($this->reg_ap_trib_sn);
    }

    public function regApIbsCbsSnEnum(): ?FiscalNfseSdkNfseRegApIbsCbsSnEnum
    {
        return $this->reg_ap_ibs_cbs_sn === null ? null : FiscalNfseSdkNfseRegApIbsCbsSnEnum::tryFrom($this->reg_ap_ibs_cbs_sn);
    }

    public function regEspTribEnum(): ?FiscalNfseSdkIssuerRegEspTribEnum
    {
        return $this->reg_esp_trib === null ? null : FiscalNfseSdkIssuerRegEspTribEnum::tryFrom($this->reg_esp_trib);
    }

    public function indDestEnum(): ?FiscalNfseSdkNfseIndDestEnum
    {
        return $this->ind_dest === null ? null : FiscalNfseSdkNfseIndDestEnum::tryFrom($this->ind_dest);
    }

    public function tribIssqnEnum(): ?FiscalNfseSdkNfseTribIssqnEnum
    {
        return $this->trib_issqn === null ? null : FiscalNfseSdkNfseTribIssqnEnum::tryFrom($this->trib_issqn);
    }

    public function tpImunidadeEnum(): ?FiscalNfseSdkNfseTpImunidadeEnum
    {
        return $this->tp_imunidade === null ? null : FiscalNfseSdkNfseTpImunidadeEnum::tryFrom($this->tp_imunidade);
    }

    public function exigSuspTpSuspEnum(): ?FiscalNfseSdkNfseTpSuspEnum
    {
        return $this->exig_susp_tp_susp === null ? null : FiscalNfseSdkNfseTpSuspEnum::tryFrom($this->exig_susp_tp_susp);
    }

    public function tpRetIssqnEnum(): ?FiscalNfseSdkNfseTpRetIssqnEnum
    {
        return $this->tp_ret_issqn === null ? null : FiscalNfseSdkNfseTpRetIssqnEnum::tryFrom($this->tp_ret_issqn);
    }

    public function tpRetPisCofinsEnum(): ?FiscalNfseSdkNfseTpRetPisCofinsEnum
    {
        return $this->tp_ret_pis_cofins === null ? null : FiscalNfseSdkNfseTpRetPisCofinsEnum::tryFrom($this->tp_ret_pis_cofins);
    }

    public function totTribModeEnum(): ?FiscalNfseSdkNfseTotTribModeEnum
    {
        return $this->tot_trib_mode === null ? null : FiscalNfseSdkNfseTotTribModeEnum::tryFrom($this->tot_trib_mode);
    }

    public function ambGerEnum(): ?FiscalNfseSdkNfseAmbGerEnum
    {
        return $this->amb_ger === null ? null : FiscalNfseSdkNfseAmbGerEnum::tryFrom($this->amb_ger);
    }

    public function tpEmisEnum(): ?FiscalNfseSdkNfseTpEmisEnum
    {
        return $this->tp_emis === null ? null : FiscalNfseSdkNfseTpEmisEnum::tryFrom($this->tp_emis);
    }

    public function procEmiEnum(): ?FiscalNfseSdkNfseProcEmiEnum
    {
        return $this->proc_emi === null ? null : FiscalNfseSdkNfseProcEmiEnum::tryFrom($this->proc_emi);
    }

    public function tpBmEnum(): ?FiscalNfseSdkNfseTpBmEnum
    {
        return $this->tp_bm === null ? null : FiscalNfseSdkNfseTpBmEnum::tryFrom($this->tp_bm);
    }
}
