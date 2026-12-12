<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseBcAdjustmentDocKindEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCNaoNifEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTipoChaveDfeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_bc_adjustment_documents` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK
 * interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseBcAdjustmentDocumentViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseBcAdjustmentDocumentViewDto extends FiscalNfseSdkDto
{
    /** 1..1000 */
    public ?int $sequence = null;

    /**
     * [tpAjusteBC] NT 009: 2 Materiais; 5 Repasse consorciado; 6 Repasse plano de saúde; 7 Serviços; 8
     * Subempreitada; 9 Profissional parceiro; 99 Outras (ISSQN); 101 Repasse corretores; 102 Agência
     * de turismo; 103/104 Agência de publicidade (produção externa/mídia); 105 Glosa saúde; 199 Outros
     * reembolsos. LEGADO produção: 1 Alimentação/frigobar; 3 Produção externa; 4 Reembolso de despesas
     * (tpDedRed). 101..104/199 viram tpReeRepRes 01..04/99 em produção.
     */
    public ?int $tp_ajuste_bc = null;

    /** [xTpAjusteBC] Obrigatório em 99 e 199 (produção: xDescOutDed / xTpReeRepRes). */
    public ?string $x_tp_ajuste_bc = null;

    /** [vTotDoc] (produção: vDedutivelRedutivel / vlrReeRepRes). */
    public ?string $v_tot_doc = null;

    /** [vAjusteAplic] <= v_tot_doc (produção: vDeducaoReducao). */
    public ?string $v_ajuste_aplic = null;

    /** [dtEmiDoc] */
    public ?string $dt_emi_doc = null;

    /** [dtCompDoc] */
    public ?string $dt_comp_doc = null;

    /**
     * CHOICE do documento. NFSE_MUN e NF_NFS só existem no leiaute de produção (docDedRed).
     *
     * Valor de FiscalNfseSdkNfseBcAdjustmentDocKindEnum; use `docKindEnum()`.
     */
    public ?string $doc_kind = null;

    /**
     * [dFeNacional/tipoChaveDFe] 1 NFS-e; 2 NF-e; 3 CT-e; 9 Outro.
     *
     * Valor de FiscalNfseSdkNfseTipoChaveDfeEnum; use `tipoChaveDfeEnum()`.
     */
    public ?string $tipo_chave_dfe = null;

    /** [xTipoChaveDFe] Só quando 9. */
    public ?string $x_tipo_chave_dfe = null;

    /** [chaveDFe] (produção: chNFSe 50 ou chNFe 44). */
    public ?string $chave_dfe = null;

    /** [docFiscalOutro/cMunDocFiscal] */
    public ?string $c_mun_doc_fiscal = null;

    /** [docFiscalOutro/nDocFiscal] (produção: nDocFisc). */
    public ?string $n_doc_fiscal = null;

    /** [docFiscalOutro/xDocFiscal] */
    public ?string $x_doc_fiscal = null;

    /** [docOutro/nDoc] */
    public ?string $n_doc = null;

    /** [docOutro/xDoc] */
    public ?string $x_doc = null;

    /** LEGADO [NFSeMun/nNFSeMun] NFS-e municipal (padrão anterior); usa c_mun_doc_fiscal. */
    public ?string $n_nfse_mun = null;

    /** LEGADO [NFSeMun/cVerifNFSeMun] */
    public ?string $c_verif_nfse_mun = null;

    /** LEGADO [NFNFS/nNFS] Nota em papel. */
    public ?string $n_nfs = null;

    /** LEGADO [NFNFS/modNFS] */
    public ?string $mod_nfs = null;

    /** LEGADO [NFNFS/serieNFS] */
    public ?string $serie_nfs = null;

    /** [fornec/CNPJ] */
    public ?string $fornec_cnpj = null;

    /** [fornec/CPF] */
    public ?string $fornec_cpf = null;

    /** [fornec/NIF] */
    public ?string $fornec_nif = null;

    /**
     * [fornec/cNaoNIF]
     *
     * Valor de FiscalNfseSdkNfseCNaoNifEnum; use `fornecCNaoNifEnum()`.
     */
    public ?string $fornec_c_nao_nif = null;

    /** [fornec/CAEPF] */
    public ?string $fornec_caepf = null;

    /** [fornec/IM] */
    public ?string $fornec_im = null;

    /** [fornec/xNome] */
    public ?string $fornec_x_nome = null;

    /** [fornec/end/endNac/cMun] */
    public ?string $fornec_c_mun = null;

    /** [fornec/end/endNac/CEP] */
    public ?string $fornec_cep = null;

    /** [fornec/end/endExt/cPais] */
    public ?string $fornec_c_pais = null;

    /** [fornec/end/endExt/cEndPost] */
    public ?string $fornec_c_end_post = null;

    /** [fornec/end/endExt/xCidade] */
    public ?string $fornec_x_cidade = null;

    /** [fornec/end/endExt/xEstProvReg] */
    public ?string $fornec_x_est_prov_reg = null;

    /** [fornec/end/xLgr] */
    public ?string $fornec_x_lgr = null;

    /** [fornec/end/nro] */
    public ?string $fornec_nro = null;

    /** [fornec/end/xCpl] */
    public ?string $fornec_x_cpl = null;

    /** [fornec/end/xBairro] */
    public ?string $fornec_x_bairro = null;

    /** [fornec/fone] */
    public ?string $fornec_fone = null;

    /** [fornec/email] */
    public ?string $fornec_email = null;

    public function docKindEnum(): ?FiscalNfseSdkNfseBcAdjustmentDocKindEnum
    {
        return $this->doc_kind === null ? null : FiscalNfseSdkNfseBcAdjustmentDocKindEnum::tryFrom($this->doc_kind);
    }

    public function tipoChaveDfeEnum(): ?FiscalNfseSdkNfseTipoChaveDfeEnum
    {
        return $this->tipo_chave_dfe === null ? null : FiscalNfseSdkNfseTipoChaveDfeEnum::tryFrom($this->tipo_chave_dfe);
    }

    public function fornecCNaoNifEnum(): ?FiscalNfseSdkNfseCNaoNifEnum
    {
        return $this->fornec_c_nao_nif === null ? null : FiscalNfseSdkNfseCNaoNifEnum::tryFrom($this->fornec_c_nao_nif);
    }
}
