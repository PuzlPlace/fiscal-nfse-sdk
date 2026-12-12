<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Retenção do ISSQN (`tpRetISSQN`).
 *
 * Espelho de `NfseTpRetIssqnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpRetIssqnEnum: string
{
    /** Não retido */
    case NOT_WITHHELD = '1';

    /** Retido pelo tomador */
    case WITHHELD_BY_TAKER = '2';

    /** Retido pelo intermediário */
    case WITHHELD_BY_INTERMEDIARY = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_WITHHELD => 'Não retido',
            self::WITHHELD_BY_TAKER => 'Retido pelo tomador',
            self::WITHHELD_BY_INTERMEDIARY => 'Retido pelo intermediário',
        };
    }
}
