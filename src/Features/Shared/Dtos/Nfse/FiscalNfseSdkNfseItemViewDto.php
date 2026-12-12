<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_items` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseItemViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseItemViewDto extends FiscalNfseSdkDto
{
    /** Ordem do item na nota. */
    public ?int $sequence = null;

    /** Descrição do item. */
    public ?string $description = null;

    /** Quantidade. */
    public ?string $quantity = null;

    /** Preço unitário. */
    public ?string $unit_price = null;

    /** Desconto incondicionado do item. */
    public ?string $v_desc_incond = null;

    /** Desconto condicionado do item. */
    public ?string $v_desc_cond = null;

    /** Quantity x unit_price (curr()); soma = nfses.v_serv. */
    public ?string $total = null;
}
