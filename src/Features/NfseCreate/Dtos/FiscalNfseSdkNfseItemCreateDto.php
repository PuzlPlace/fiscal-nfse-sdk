<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_items` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Item interno que compoe `v_serv` (nao vai ao XML). `sequence` e `total` (quantity x unit_price)
 * sao da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseItemCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseItemCreateDto extends FiscalNfseSdkInputDto
{
    /** Descrição do item. */
    #[PzRequired, PzLength(max: 2000)]
    public ?string $description = null;

    /**
     * Quantidade.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(11, 4)]
    public int|float|string|null $quantity = null;

    /**
     * Preço unitário.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(11, 4)]
    public int|float|string|null $unit_price = null;

    /**
     * Desconto incondicionado do item.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_desc_incond = null;

    /**
     * Desconto condicionado do item.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_desc_cond = null;
}
