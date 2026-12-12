<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_condominium_charges` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * Cobranca condominial; `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseCondominiumChargeCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumChargeCreateDto extends FiscalNfseSdkInputDto
{
    /**
     * [gCobranca/tpCobranca] 01 Ordinário; 02 Privativo; 03 Fundo de promoção; 04 Impostos e taxas; 05
     * Fundo de reserva; 99 Outra.
     */
    #[PzRequired, PzLength(min: 2, max: 2)]
    public ?string $tp_cobranca = null;

    /** [gCobranca/xTpCobranca] */
    #[PzLength(max: 150)]
    public ?string $x_tp_cobranca = null;

    /**
     * [gCobranca/vCobranca]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_cobranca = null;

    /** @var array<int, FiscalNfseSdkNfseCondominiumChargeDetailCreateDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseCondominiumChargeDetailCreateDto::class), PzMax(20)]
    public array $nfse_condominium_charge_details = [];
}
