<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMdPrestacaoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMdicEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMovTempBensEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseVincPrestEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_foreign_trades` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseForeignTradeViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseForeignTradeViewDto extends FiscalNfseSdkDto
{
    /** Valor de FiscalNfseSdkNfseMdPrestacaoEnum; use `mdPrestacaoEnum()`. */
    public ?string $md_prestacao = null;

    /** Valor de FiscalNfseSdkNfseVincPrestEnum; use `vincPrestEnum()`. */
    public ?string $vinc_prest = null;

    public ?string $tp_moeda = null;

    public ?string $n_fatura = null;

    public ?string $v_fatura = null;

    public ?string $mec_af_comex_p = null;

    public ?string $mec_af_comex_t = null;

    /** Valor de FiscalNfseSdkNfseMovTempBensEnum; use `movTempBensEnum()`. */
    public ?string $mov_temp_bens = null;

    public ?string $n_duimp = null;

    public ?string $n_due = null;

    /** Valor de FiscalNfseSdkNfseMdicEnum; use `mdicEnum()`. */
    public ?string $mdic = null;

    public ?string $n_cont_cambio = null;

    public function mdPrestacaoEnum(): ?FiscalNfseSdkNfseMdPrestacaoEnum
    {
        return $this->md_prestacao === null ? null : FiscalNfseSdkNfseMdPrestacaoEnum::tryFrom($this->md_prestacao);
    }

    public function vincPrestEnum(): ?FiscalNfseSdkNfseVincPrestEnum
    {
        return $this->vinc_prest === null ? null : FiscalNfseSdkNfseVincPrestEnum::tryFrom($this->vinc_prest);
    }

    public function movTempBensEnum(): ?FiscalNfseSdkNfseMovTempBensEnum
    {
        return $this->mov_temp_bens === null ? null : FiscalNfseSdkNfseMovTempBensEnum::tryFrom($this->mov_temp_bens);
    }

    public function mdicEnum(): ?FiscalNfseSdkNfseMdicEnum
    {
        return $this->mdic === null ? null : FiscalNfseSdkNfseMdicEnum::tryFrom($this->mdic);
    }
}
