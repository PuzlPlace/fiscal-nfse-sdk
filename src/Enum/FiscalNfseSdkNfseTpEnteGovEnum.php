<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do ente governamental (`IBSCBS/tpEnteGov`).
 *
 * Espelho de `NfseTpEnteGovEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpEnteGovEnum: string
{
    /** União */
    case UNION = '1';

    /** Estado */
    case STATE = '2';

    /** Distrito Federal */
    case FEDERAL_DISTRICT = '3';

    /** Município */
    case MUNICIPALITY = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::UNION => 'União',
            self::STATE => 'Estado',
            self::FEDERAL_DISTRICT => 'Distrito Federal',
            self::MUNICIPALITY => 'Município',
        };
    }
}
