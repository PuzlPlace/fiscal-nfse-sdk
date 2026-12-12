<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Retenção de PIS/COFINS/CSLL (`tpRetPisCofins`).
 *
 * Espelho de `NfseTpRetPisCofinsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpRetPisCofinsEnum: string
{
    /** PIS/COFINS/CSLL não retidos */
    case NONE_WITHHELD = '0';

    /** PIS/COFINS retidos (legado) */
    case PIS_COFINS_WITHHELD = '1';

    /** PIS/COFINS não retidos (legado) */
    case PIS_COFINS_NOT_WITHHELD = '2';

    /** PIS, COFINS e CSLL retidos */
    case PIS_COFINS_CSLL_WITHHELD = '3';

    /** PIS e COFINS retidos, CSLL não retido */
    case PIS_COFINS_WITHHELD_CSLL_NOT = '4';

    /** PIS retido, COFINS e CSLL não retidos */
    case PIS_WITHHELD_COFINS_CSLL_NOT = '5';

    /** COFINS retido, PIS e CSLL não retidos */
    case COFINS_WITHHELD_PIS_CSLL_NOT = '6';

    /** COFINS e CSLL retidos, PIS não retido */
    case COFINS_CSLL_WITHHELD_PIS_NOT = '7';

    /** CSLL retido, PIS e COFINS não retidos */
    case CSLL_WITHHELD_PIS_COFINS_NOT = '8';

    /** PIS e CSLL retidos, COFINS não retido */
    case PIS_CSLL_WITHHELD_COFINS_NOT = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE_WITHHELD => 'PIS/COFINS/CSLL não retidos',
            self::PIS_COFINS_WITHHELD => 'PIS/COFINS retidos (legado)',
            self::PIS_COFINS_NOT_WITHHELD => 'PIS/COFINS não retidos (legado)',
            self::PIS_COFINS_CSLL_WITHHELD => 'PIS, COFINS e CSLL retidos',
            self::PIS_COFINS_WITHHELD_CSLL_NOT => 'PIS e COFINS retidos, CSLL não retido',
            self::PIS_WITHHELD_COFINS_CSLL_NOT => 'PIS retido, COFINS e CSLL não retidos',
            self::COFINS_WITHHELD_PIS_CSLL_NOT => 'COFINS retido, PIS e CSLL não retidos',
            self::COFINS_CSLL_WITHHELD_PIS_NOT => 'COFINS e CSLL retidos, PIS não retido',
            self::CSLL_WITHHELD_PIS_COFINS_NOT => 'CSLL retido, PIS e COFINS não retidos',
            self::PIS_CSLL_WITHHELD_COFINS_NOT => 'PIS e CSLL retidos, COFINS não retido',
        };
    }
}
