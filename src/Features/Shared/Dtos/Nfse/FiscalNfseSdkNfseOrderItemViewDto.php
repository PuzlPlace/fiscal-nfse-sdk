<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_order_items` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseOrderItemViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseOrderItemViewDto extends FiscalNfseSdkDto
{
    /** 1..99 */
    public ?int $sequence = null;

    /** [infoCompl/gItemPed/xItemPed] */
    public ?string $x_item_ped = null;
}
