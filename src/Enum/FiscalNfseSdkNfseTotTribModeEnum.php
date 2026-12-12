<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Qual escolha do grupo totTrib vai no XML (não é tag) (`totTrib`).
 *
 * Espelho de `NfseTotTribModeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTotTribModeEnum: string
{
    /** Valor aproximado dos tributos (vTotTrib) */
    case VALUE = 'VALUE';

    /** Percentual aproximado dos tributos (pTotTrib) */
    case PERCENT = 'PERCENT';

    /** Percentual do Simples Nacional (pTotTribSN) */
    case SN_PERCENT = 'SN_PERCENT';

    /** Não informar (indTotTrib = 0) */
    case NONE = 'NONE';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::VALUE => 'Valor aproximado dos tributos (vTotTrib)',
            self::PERCENT => 'Percentual aproximado dos tributos (pTotTrib)',
            self::SN_PERCENT => 'Percentual do Simples Nacional (pTotTribSN)',
            self::NONE => 'Não informar (indTotTrib = 0)',
        };
    }
}
