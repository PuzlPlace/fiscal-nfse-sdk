<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseTpDescontoEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_condominium_discounts` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseCondominiumDiscountViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseCondominiumDiscountViewDto extends FiscalNfseSdkDto
{
    /** 1..10 */
    public ?int $sequence = null;

    /**
     * [gDesconto/tpDesconto] 1 Incondicionado; 2 Condicionado.
     *
     * Valor de FiscalNfseSdkNfseTpDescontoEnum; use `tpDescontoEnum()`.
     */
    public ?string $tp_desconto = null;

    /** [gDesconto/vDesconto] */
    public ?string $v_desconto = null;

    /** [gDesconto/xTpDesconto] */
    public ?string $x_tp_desconto = null;

    public function tpDescontoEnum(): ?FiscalNfseSdkNfseTpDescontoEnum
    {
        return $this->tp_desconto === null ? null : FiscalNfseSdkNfseTpDescontoEnum::tryFrom($this->tp_desconto);
    }
}
