<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_condominium_charge_details` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK
 * interna.
 *
 * Espelho de `NfseCondominiumChargeDetailViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumChargeDetailViewDto extends FiscalNfseSdkDto
{
    /**
     * [gDetCobranca/tpDetCobranca] 001..036, 999 (energia, água, IPTU, fundo de reserva...); deve
     * casar com tpCobranca.
     */
    public ?string $tp_det_cobranca = null;

    /** [gDetCobranca/xTpDetCobranca] */
    public ?string $x_tp_det_cobranca = null;

    /** [gDetCobranca/vDetCobranca] */
    public ?string $v_det_cobranca = null;
}
