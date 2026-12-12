<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo da suspensão da exigibilidade do ISSQN (`exigSusp/tpSusp`).
 *
 * Espelho de `NfseTpSuspEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpSuspEnum: string
{
    /** Decisão judicial */
    case JUDICIAL_DECISION = '1';

    /** Processo administrativo */
    case ADMINISTRATIVE_PROCESS = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::JUDICIAL_DECISION => 'Decisão judicial',
            self::ADMINISTRATIVE_PROCESS => 'Processo administrativo',
        };
    }
}
