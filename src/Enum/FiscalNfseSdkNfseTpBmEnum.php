<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do benefício municipal aplicado (`valores/tpBM`).
 *
 * Espelho de `NfseTpBmEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpBmEnum: string
{
    /** Isenção */
    case EXEMPTION = '1';

    /** Redução da BC em % */
    case PERCENT_REDUCTION = '2';

    /** Redução da BC em R$ */
    case VALUE_REDUCTION = '3';

    /** Alíquota diferenciada */
    case DIFFERENTIATED_RATE = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::EXEMPTION => 'Isenção',
            self::PERCENT_REDUCTION => 'Redução da BC em %',
            self::VALUE_REDUCTION => 'Redução da BC em R$',
            self::DIFFERENTIATED_RATE => 'Alíquota diferenciada',
        };
    }
}
