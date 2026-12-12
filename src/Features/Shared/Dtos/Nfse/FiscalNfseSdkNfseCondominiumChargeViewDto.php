<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfse_condominium_charges` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseCondominiumChargeViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumChargeViewDto extends FiscalNfseSdkDto
{
    /** 1..20 */
    public ?int $sequence = null;

    /**
     * [gCobranca/tpCobranca] 01 Ordinário; 02 Privativo; 03 Fundo de promoção; 04 Impostos e taxas; 05
     * Fundo de reserva; 99 Outra.
     */
    public ?string $tp_cobranca = null;

    /** [gCobranca/xTpCobranca] */
    public ?string $x_tp_cobranca = null;

    /** [gCobranca/vCobranca] */
    public ?string $v_cobranca = null;

    /** @var array<int, FiscalNfseSdkNfseCondominiumChargeDetailViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumChargeDetailViewDto::class)]
    public array $nfse_condominium_charge_details = [];
}
