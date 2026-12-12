<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerSeriesNumberingModeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Série da DPS do emitente num ambiente — item de `issuer_series` no `issuerUpsert()`.
 *
 * A série é identificada por `tp_amb` + `serie`: no upsert de um emitente que já existe, a
 * série com o mesmo par é atualizada, a nova é criada e a que não for mencionada fica como
 * está. Para deixar de usar uma série, mande-a com `is_active = false`.
 *
 * Faixa aceita: 1 a 89999 (NT 009). A série e o número formam o id da DPS, então cada sistema
 * que emite pelo mesmo CNPJ precisa da sua própria série.
 */
final class FiscalNfseSdkIssuerSeriesDto extends FiscalNfseSdkInputDto
{
    #[PzRequired]
    public ?FiscalNfseSdkTpAmbEnum $tp_amb = null;

    #[PzRequired, PzMin(1), PzMax(89999)]
    public ?int $serie = null;

    #[PzLength(max: 60)]
    public ?string $description = null;

    /** `AUTO`: a API numera. `MANUAL`: cada emissão informa o `n_dps`. Série nova sem modo nasce `AUTO`. */
    public ?FiscalNfseSdkIssuerSeriesNumberingModeEnum $numbering_mode = null;

    /**
     * Próximo número a usar (`AUTO`) ou a marca d'água (`MANUAL`). Numa série nova, ausente
     * começa em 1. Numa série existente, ausente ou menor que o atual mantém o atual: a
     * numeração fiscal nunca volta.
     */
    #[PzMin(1), PzMax(1000000000000000)]
    public ?int $next_number = null;

    #[PzRequired]
    public ?bool $is_active = null;
}
