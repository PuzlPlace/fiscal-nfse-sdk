<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_condominium_charge_details` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * Detalhe da cobranca condominial.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseCondominiumChargeDetailCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumChargeDetailCreateDto extends FiscalNfseSdkInputDto
{
    /**
     * [gDetCobranca/tpDetCobranca] 001..036, 999 (energia, água, IPTU, fundo de reserva...); deve
     * casar com tpCobranca.
     */
    #[PzRequired, PzLength(min: 3, max: 3)]
    public ?string $tp_det_cobranca = null;

    /** [gDetCobranca/xTpDetCobranca] */
    #[PzLength(max: 150)]
    public ?string $x_tp_det_cobranca = null;

    /**
     * [gDetCobranca/vDetCobranca]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_det_cobranca = null;
}
