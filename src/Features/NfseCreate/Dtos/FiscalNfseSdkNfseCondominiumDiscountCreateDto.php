<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpDescontoEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_condominium_discounts` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * Desconto condominial; `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseCondominiumDiscountCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumDiscountCreateDto extends FiscalNfseSdkInputDto
{
    /** [gDesconto/tpDesconto] 1 Incondicionado; 2 Condicionado. */
    #[PzRequired]
    public ?FiscalNfseSdkNfseTpDescontoEnum $tp_desconto = null;

    /**
     * [gDesconto/vDesconto]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_desconto = null;

    /** [gDesconto/xTpDesconto] */
    #[PzRequired, PzLength(max: 150)]
    public ?string $x_tp_desconto = null;
}
