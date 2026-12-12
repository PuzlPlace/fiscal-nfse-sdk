<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_real_estate_unit_adjustments` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * Ajuste da BC da unidade imobiliaria.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseRealEstateUnitAdjustmentCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseRealEstateUnitAdjustmentCreateDto extends FiscalNfseSdkInputDto
{
    /**
     * [tpAjusteBCLocImoveis] 01 Tributos no aluguel (IPTU); 02 Emolumentos; 03 Condomínio; 04 Redutor
     * social; 99 Outras.
     */
    #[PzRequired]
    public ?FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum $tp_ajuste_bc_loc_imoveis = null;

    /** [xTpAjusteBCLocImoveis] Obrigatório em 99. */
    #[PzLength(max: 150)]
    public ?string $x_tp_ajuste_bc_loc_imoveis = null;

    /**
     * [vAjusteBCLocImoveis]
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_ajuste_bc_loc_imoveis = null;
}
