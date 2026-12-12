<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Emitente da DPS (`tpEmit`).
 *
 * Espelho de `NfseTpEmitEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpEmitEnum: string
{
    /** Prestador */
    case PROVIDER = '1';

    /** Tomador */
    case TAKER = '2';

    /** Intermediário */
    case INTERMEDIARY = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PROVIDER => 'Prestador',
            self::TAKER => 'Tomador',
            self::INTERMEDIARY => 'Intermediário',
        };
    }
}
