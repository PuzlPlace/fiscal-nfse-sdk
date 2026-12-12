<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Quem numera a série da DPS: a API (`AUTO`) ou o integrador, com `n_dps` em cada emissão
 * (`MANUAL`).
 *
 * Espelho de `IssuerSeriesNumberingModeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerSeriesNumberingModeEnum: string
{
    /** A API reserva o proximo numero; o payload da emissao nao traz `n_dps` */
    case AUTO = 'AUTO';

    /** O integrador informa `n_dps` em toda emissao; a API so confere que o numero esta livre */
    case MANUAL = 'MANUAL';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::AUTO => 'A API reserva o proximo numero; o payload da emissao nao traz `n_dps`',
            self::MANUAL => 'O integrador informa `n_dps` em toda emissao; a API so confere que o numero esta livre',
        };
    }
}
