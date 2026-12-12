<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndDoacaoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndFinalEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIndZfmalcEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpEnteGovEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpOperEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_ibs_cbs` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseIbsCbsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseIbsCbsViewDto extends FiscalNfseSdkDto
{
    /**
     * [indFinal] Uso ou consumo pessoal (art. 57 LC 214).
     *
     * Valor de FiscalNfseSdkNfseIndFinalEnum; use `indFinalEnum()`.
     */
    public ?string $ind_final = null;

    /** [cIndOp] Indicador da operação (tabela oficial); define o local da operação. */
    public ?string $c_ind_op = null;

    /**
     * [indZFMALC] NT 007: CBS zero ZFM/ALC (arts. 451/466).
     *
     * Valor de FiscalNfseSdkNfseIndZfmalcEnum; use `indZfmalcEnum()`.
     */
    public ?string $ind_zfmalc = null;

    /**
     * [tpOper] Ente governamental/imóvel: 1 Fornec. c/ pgto posterior; 2 Receb. c/ fornec. realizado;
     * 3 Fornec. c/ pgto realizado; 4 Receb. c/ fornec. posterior; 5 Concomitantes.
     *
     * Valor de FiscalNfseSdkNfseTpOperEnum; use `tpOperEnum()`.
     */
    public ?string $tp_oper = null;

    /**
     * [tpEnteGov] 1 União; 2 Estado; 3 DF; 4 Município (gera pRedutor).
     *
     * Valor de FiscalNfseSdkNfseTpEnteGovEnum; use `tpEnteGovEnum()`.
     */
    public ?string $tp_ente_gov = null;

    /**
     * [indDoacao] NT 009: operação de doação.
     *
     * Valor de FiscalNfseSdkNfseIndDoacaoEnum; use `indDoacaoEnum()`.
     */
    public ?string $ind_doacao = null;

    /** [valores/trib/CST] (produção: dentro de gIBSCBS). */
    public ?string $cst = null;

    /** [valores/trib/cClassTrib] Classificação tributária (tabela oficial). */
    public ?string $c_class_trib = null;

    /** [gIBSCBS/cCredPres] */
    public ?string $c_cred_pres = null;

    /** [gTribRegular/CSTReg] */
    public ?string $cst_reg = null;

    /** [gTribRegular/cClassTribReg] */
    public ?string $c_class_trib_reg = null;

    /** [gDif/pDifUF] */
    public ?string $p_dif_uf = null;

    /** [gDif/pDifMun] */
    public ?string $p_dif_mun = null;

    /** [gDif/pDifCBS] */
    public ?string $p_dif_cbs = null;

    /** [gIBSCBSAjuste/vIBS] NT 009, notas de ajuste. */
    public ?string $ajuste_v_ibs = null;

    /** [gIBSCBSAjuste/vCBS] */
    public ?string $ajuste_v_cbs = null;

    /** [gEstornoCred/vIBSEstCred] NT 009. */
    public ?string $estorno_v_ibs = null;

    /** [gEstornoCred/vCBSEstCred] */
    public ?string $estorno_v_cbs = null;

    /** [imovel/cMun] NT 009/PR. Linha em nfse_real_estate_units = grupo imovel presente. */
    public ?string $imovel_c_mun = null;

    /** [imovel/gLocacao/pCopropriedade] (100 se único locador). */
    public ?string $loc_p_copropriedade = null;

    /** [gLocacao/vTotOper] */
    public ?string $loc_v_tot_oper = null;

    /** [gLocacao/vDescIncondTot] */
    public ?string $loc_v_desc_incond_tot = null;

    /** [gLocacao/vDescCondTot] */
    public ?string $loc_v_desc_cond_tot = null;

    /** [gLocacao/dVencOrig] */
    public ?string $loc_d_venc_orig = null;

    /** [condominios/dVencOrig] NT 009 (99.05.01). Presente = grupo condominios. */
    public ?string $cond_d_venc_orig = null;

    /** [verCalcIBSCBS] NT 009. */
    public ?string $ver_calc_ibs_cbs = null;

    /** [cLocalidadeIncid] 9999999 = exterior. */
    public ?string $c_localidade_incid = null;

    /** [pRedutor] Compra governamental. */
    public ?string $p_redutor = null;

    /** [valores/vBC] 2026: vServ-descIncond-ajustes-vISSQN-vPIS-vCOFINS; 2027+: sem PIS/COFINS. */
    public ?string $v_bc = null;

    /** [vCalcAjusteBCIBSCBS] (produção: vCalcReeRepRes). */
    public ?string $v_calc_ajuste_bc_ibs_cbs = null;

    /** [vCalcAjusteBCLocImoveis] */
    public ?string $v_calc_ajuste_bc_loc_imoveis = null;

    /** [vReceitaBrutaSN] NT 009. */
    public ?string $v_receita_bruta_sn = null;

    /** [uf/pIBSUF] */
    public ?string $p_ibs_uf = null;

    /** [uf/pRedAliqUF] */
    public ?string $p_red_aliq_uf = null;

    /** [uf/pAliqEfetUF] */
    public ?string $p_aliq_efet_uf = null;

    /** [mun/pIBSMun] */
    public ?string $p_ibs_mun = null;

    /** [mun/pRedAliqMun] */
    public ?string $p_red_aliq_mun = null;

    /** [mun/pAliqEfetMun] */
    public ?string $p_aliq_efet_mun = null;

    /** [fed/pCBS] */
    public ?string $p_cbs = null;

    /** [fed/pRedAliqCBS] */
    public ?string $p_red_aliq_cbs = null;

    /** [fed/pAliqEfetCBS] */
    public ?string $p_aliq_efet_cbs = null;

    /** [totCIBS/vTotNF] 2026 = vLiq; 2027+ = vLiq + vCBS + vIBSTot. */
    public ?string $v_tot_nf = null;

    /** [gIBS/vIBSTot] */
    public ?string $v_ibs_tot = null;

    /** [gIBSCredPres/pCredPresIBS] */
    public ?string $p_cred_pres_ibs = null;

    /** [gIBSCredPres/vCredPresIBS] */
    public ?string $v_cred_pres_ibs = null;

    /** [gIBSUFTot/vDifUF] */
    public ?string $v_dif_uf = null;

    /** [gIBSUFTot/vIBSUF] */
    public ?string $v_ibs_uf = null;

    /** [gIBSMunTot/vDifMun] */
    public ?string $v_dif_mun = null;

    /** [gIBSMunTot/vIBSMun] */
    public ?string $v_ibs_mun = null;

    /** [gCBSCredPres/pCredPresCBS] */
    public ?string $p_cred_pres_cbs = null;

    /** [gCBSCredPres/vCredPresCBS] */
    public ?string $v_cred_pres_cbs = null;

    /** [gCBS/vDifCBS] */
    public ?string $v_dif_cbs = null;

    /** [gCBS/vCBS] */
    public ?string $v_cbs = null;

    /** [gTribRegular/pAliqEfeRegIBSUF] */
    public ?string $reg_p_aliq_efe_ibs_uf = null;

    /** [gTribRegular/vTribRegIBSUF] */
    public ?string $reg_v_trib_ibs_uf = null;

    /** [gTribRegular/pAliqEfeRegIBSMun] */
    public ?string $reg_p_aliq_efe_ibs_mun = null;

    /** [gTribRegular/vTribRegIBSMun] */
    public ?string $reg_v_trib_ibs_mun = null;

    /** [gTribRegular/pAliqEfeRegCBS] */
    public ?string $reg_p_aliq_efe_cbs = null;

    /** [gTribRegular/vTribRegCBS] */
    public ?string $reg_v_trib_cbs = null;

    /** [gTribCompraGov/pIBSUF] */
    public ?string $gov_p_ibs_uf = null;

    /** [gTribCompraGov/vIBSUF] */
    public ?string $gov_v_ibs_uf = null;

    /** [gTribCompraGov/pIBSMun] */
    public ?string $gov_p_ibs_mun = null;

    /** [gTribCompraGov/vIBSMun] */
    public ?string $gov_v_ibs_mun = null;

    /** [gTribCompraGov/pCBS] */
    public ?string $gov_p_cbs = null;

    /** [gTribCompraGov/vCBS] */
    public ?string $gov_v_cbs = null;

    /** [gTribSN/pIBSSN] NT 009. */
    public ?string $sn_p_ibs = null;

    /** [gTribSN/vIBSSN] */
    public ?string $sn_v_ibs = null;

    /** [gTribSN/pCBSSN] */
    public ?string $sn_p_cbs = null;

    /** [gTribSN/vCBSSN] */
    public ?string $sn_v_cbs = null;

    public function indFinalEnum(): ?FiscalNfseSdkNfseIndFinalEnum
    {
        return $this->ind_final === null ? null : FiscalNfseSdkNfseIndFinalEnum::tryFrom($this->ind_final);
    }

    public function indZfmalcEnum(): ?FiscalNfseSdkNfseIndZfmalcEnum
    {
        return $this->ind_zfmalc === null ? null : FiscalNfseSdkNfseIndZfmalcEnum::tryFrom($this->ind_zfmalc);
    }

    public function tpOperEnum(): ?FiscalNfseSdkNfseTpOperEnum
    {
        return $this->tp_oper === null ? null : FiscalNfseSdkNfseTpOperEnum::tryFrom($this->tp_oper);
    }

    public function tpEnteGovEnum(): ?FiscalNfseSdkNfseTpEnteGovEnum
    {
        return $this->tp_ente_gov === null ? null : FiscalNfseSdkNfseTpEnteGovEnum::tryFrom($this->tp_ente_gov);
    }

    public function indDoacaoEnum(): ?FiscalNfseSdkNfseIndDoacaoEnum
    {
        return $this->ind_doacao === null ? null : FiscalNfseSdkNfseIndDoacaoEnum::tryFrom($this->ind_doacao);
    }
}
