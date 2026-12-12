<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerSeriesNumberingModeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Série da DPS do emitente num ambiente. `next_number` é o próximo número (`AUTO`) ou a marca
 * d'água (`MANUAL`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerSeriesViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkIssuerSeriesViewDto extends FiscalNfseSdkDto
{
    public ?string $created_at = null;

    public ?string $updated_at = null;

    public ?int $id = null;

    /**
     * [tpAmb] 1=Produção; 2=Homologação (numeração independente por ambiente).
     *
     * Valor de FiscalNfseSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /**
     * [serie] Série da DPS (TSSerieDPS, sem zeros à esquerda): 1-89999. A faixa 90000-99999 é do
     * emissor público (E0010) e é recusada.
     */
    public ?int $serie = null;

    /** Descrição livre (ex.: Filial centro). */
    public ?string $description = null;

    /**
     * Quem numera a série (padrão AUTO). Ao trocar o provedor do emitente, ajuste o next_number. AUTO:
     * a API reserva o next_number e recusa n_dps no payload. MANUAL: o integrador envia n_dps em toda
     * emissão (a API recusa número já usado e não renumera na recuperação). Pode trocar a qualquer
     * momento: o next_number continua valendo.
     *
     * Valor de FiscalNfseSdkIssuerSeriesNumberingModeEnum; use `numberingModeEnum()`.
     */
    public ?string $numbering_mode = null;

    /**
     * [nDPS] AUTO: próximo número a reservar. MANUAL: maior n_dps recebido + 1 (marca d'água).
     * 1..999.999.999.999.999 (TSNumDPS, 15 dígitos); 1.000.000.000.000.000 = série esgotada.
     */
    public ?int $next_number = null;

    /** Série habilitada para emissão. */
    public ?bool $is_active = null;

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function numberingModeEnum(): ?FiscalNfseSdkIssuerSeriesNumberingModeEnum
    {
        return $this->numbering_mode === null ? null : FiscalNfseSdkIssuerSeriesNumberingModeEnum::tryFrom($this->numbering_mode);
    }
}
