<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_order_items` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Item do pedido do tomador (`infoCompl/gItemPed`); `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseOrderItemCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseOrderItemCreateDto extends FiscalNfseSdkInputDto
{
    /** [infoCompl/gItemPed/xItemPed] */
    #[PzRequired, PzLength(max: 60)]
    public ?string $x_item_ped = null;
}
