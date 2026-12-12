<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * CBS zero na ZFM/ALC (arts. 451/466 LC 214) (`IBSCBS/indZFMALC`).
 *
 * Espelho de `NfseIndZfmalcEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseIndZfmalcEnum: string
{
    /** Não */
    case NO = '0';

    /** Sim */
    case YES = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NO => 'Não',
            self::YES => 'Sim',
        };
    }
}
