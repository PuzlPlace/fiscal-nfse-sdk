<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do desconto do condomínio (`gDesconto/tpDesconto`).
 *
 * Espelho de `NfseTpDescontoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpDescontoEnum: string
{
    /** Incondicionado */
    case UNCONDITIONAL = '1';

    /** Condicionado */
    case CONDITIONAL = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::UNCONDITIONAL => 'Incondicionado',
            self::CONDITIONAL => 'Condicionado',
        };
    }
}
