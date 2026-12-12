<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseBcAdjustmentDocKindEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCNaoNifEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTipoChaveDfeEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzIsEmail;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_bc_adjustment_documents` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * Documento do ajuste da BC (`vAjusteBC/documentos`); `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseBcAdjustmentDocumentCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseBcAdjustmentDocumentCreateDto extends FiscalNfseSdkInputDto
{
    /**
     * [tpAjusteBC] NT 009: 2 Materiais; 5 Repasse consorciado; 6 Repasse plano de saúde; 7 Serviços; 8
     * Subempreitada; 9 Profissional parceiro; 99 Outras (ISSQN); 101 Repasse corretores; 102 Agência
     * de turismo; 103/104 Agência de publicidade (produção externa/mídia); 105 Glosa saúde; 199 Outros
     * reembolsos. LEGADO produção: 1 Alimentação/frigobar; 3 Produção externa; 4 Reembolso de despesas
     * (tpDedRed). 101..104/199 viram tpReeRepRes 01..04/99 em produção.
     */
    #[PzRequired, PzMin(0), PzMax(255)]
    public ?int $tp_ajuste_bc = null;

    /** [xTpAjusteBC] Obrigatório em 99 e 199 (produção: xDescOutDed / xTpReeRepRes). */
    #[PzLength(max: 150)]
    public ?string $x_tp_ajuste_bc = null;

    /**
     * [vTotDoc] (produção: vDedutivelRedutivel / vlrReeRepRes).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_tot_doc = null;

    /**
     * [vAjusteAplic] <= v_tot_doc (produção: vDeducaoReducao).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ajuste_aplic = null;

    /** [dtEmiDoc] */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $dt_emi_doc = null;

    /** [dtCompDoc] */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $dt_comp_doc = null;

    /** CHOICE do documento. NFSE_MUN e NF_NFS só existem no leiaute de produção (docDedRed). */
    #[PzRequired]
    public ?FiscalNfseSdkNfseBcAdjustmentDocKindEnum $doc_kind = null;

    /** [dFeNacional/tipoChaveDFe] 1 NFS-e; 2 NF-e; 3 CT-e; 9 Outro. */
    public ?FiscalNfseSdkNfseTipoChaveDfeEnum $tipo_chave_dfe = null;

    /** [xTipoChaveDFe] Só quando 9. */
    #[PzLength(max: 255)]
    public ?string $x_tipo_chave_dfe = null;

    /** [chaveDFe] (produção: chNFSe 50 ou chNFe 44). */
    #[PzLength(max: 50)]
    public ?string $chave_dfe = null;

    /** [docFiscalOutro/cMunDocFiscal] */
    #[PzLength(min: 7, max: 7)]
    public ?string $c_mun_doc_fiscal = null;

    /** [docFiscalOutro/nDocFiscal] (produção: nDocFisc). */
    #[PzLength(max: 255)]
    public ?string $n_doc_fiscal = null;

    /** [docFiscalOutro/xDocFiscal] */
    #[PzLength(max: 255)]
    public ?string $x_doc_fiscal = null;

    /** [docOutro/nDoc] */
    #[PzLength(max: 255)]
    public ?string $n_doc = null;

    /** [docOutro/xDoc] */
    #[PzLength(max: 255)]
    public ?string $x_doc = null;

    /** LEGADO [NFSeMun/nNFSeMun] NFS-e municipal (padrão anterior); usa c_mun_doc_fiscal. */
    #[PzLength(max: 15)]
    public ?string $n_nfse_mun = null;

    /** LEGADO [NFSeMun/cVerifNFSeMun] */
    #[PzLength(max: 9)]
    public ?string $c_verif_nfse_mun = null;

    /** LEGADO [NFNFS/nNFS] Nota em papel. */
    #[PzLength(max: 7)]
    public ?string $n_nfs = null;

    /** LEGADO [NFNFS/modNFS] */
    #[PzLength(max: 15)]
    public ?string $mod_nfs = null;

    /** LEGADO [NFNFS/serieNFS] */
    #[PzLength(max: 15)]
    public ?string $serie_nfs = null;

    /** [fornec/CNPJ] */
    #[PzLength(min: 14, max: 14), PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u')]
    public ?string $fornec_cnpj = null;

    /** [fornec/CPF] */
    #[PzLength(min: 11, max: 11), PzMatches('/^[0-9]{11}$/')]
    public ?string $fornec_cpf = null;

    /** [fornec/NIF] */
    #[PzLength(max: 40)]
    public ?string $fornec_nif = null;

    /** [fornec/cNaoNIF] */
    public ?FiscalNfseSdkNfseCNaoNifEnum $fornec_c_nao_nif = null;

    /** [fornec/CAEPF] */
    #[PzLength(min: 14, max: 14)]
    public ?string $fornec_caepf = null;

    /** [fornec/IM] */
    #[PzLength(max: 15)]
    public ?string $fornec_im = null;

    /** [fornec/xNome] */
    #[PzLength(max: 300)]
    public ?string $fornec_x_nome = null;

    /** [fornec/end/endNac/cMun] */
    #[PzLength(min: 7, max: 7), PzMatches('/^[0-9]{7}$/')]
    public ?string $fornec_c_mun = null;

    /** [fornec/end/endNac/CEP] */
    #[PzLength(min: 8, max: 8), PzMatches('/^[0-9]{8}$/')]
    public ?string $fornec_cep = null;

    /** [fornec/end/endExt/cPais] */
    #[PzLength(min: 2, max: 2)]
    public ?string $fornec_c_pais = null;

    /** [fornec/end/endExt/cEndPost] */
    #[PzLength(max: 11)]
    public ?string $fornec_c_end_post = null;

    /** [fornec/end/endExt/xCidade] */
    #[PzLength(max: 60)]
    public ?string $fornec_x_cidade = null;

    /** [fornec/end/endExt/xEstProvReg] */
    #[PzLength(max: 60)]
    public ?string $fornec_x_est_prov_reg = null;

    /** [fornec/end/xLgr] */
    #[PzLength(max: 255)]
    public ?string $fornec_x_lgr = null;

    /** [fornec/end/nro] */
    #[PzLength(max: 60)]
    public ?string $fornec_nro = null;

    /** [fornec/end/xCpl] */
    #[PzLength(max: 156)]
    public ?string $fornec_x_cpl = null;

    /** [fornec/end/xBairro] */
    #[PzLength(max: 60)]
    public ?string $fornec_x_bairro = null;

    /** [fornec/fone] */
    #[PzMatches('/^[0-9]{6,20}$/'), PzLength(max: 20)]
    public ?string $fornec_fone = null;

    /** [fornec/email] */
    #[PzIsEmail, PzLength(max: 80)]
    public ?string $fornec_email = null;
}
