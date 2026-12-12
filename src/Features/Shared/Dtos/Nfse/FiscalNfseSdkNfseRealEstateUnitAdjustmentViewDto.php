<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_real_estate_unit_adjustments` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK
 * interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseRealEstateUnitAdjustmentViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseRealEstateUnitAdjustmentViewDto extends FiscalNfseSdkDto
{
    /**
     * [tpAjusteBCLocImoveis] 01 Tributos no aluguel (IPTU); 02 Emolumentos; 03 Condomínio; 04 Redutor
     * social; 99 Outras.
     *
     * Valor de FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum; use `tpAjusteBcLocImoveisEnum()`.
     */
    public ?string $tp_ajuste_bc_loc_imoveis = null;

    /** [xTpAjusteBCLocImoveis] Obrigatório em 99. */
    public ?string $x_tp_ajuste_bc_loc_imoveis = null;

    /** [vAjusteBCLocImoveis] */
    public ?string $v_ajuste_bc_loc_imoveis = null;

    public function tpAjusteBcLocImoveisEnum(): ?FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum
    {
        return $this->tp_ajuste_bc_loc_imoveis === null ? null : FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum::tryFrom($this->tp_ajuste_bc_loc_imoveis);
    }
}
