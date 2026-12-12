<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Destinatário da operação (`indDest`).
 *
 * Espelho de `NfseIndDestEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseIndDestEnum: string
{
    /** O destinatário é o tomador */
    case TAKER = '0';

    /** Destinatário diferente do tomador */
    case OTHER = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAKER => 'O destinatário é o tomador',
            self::OTHER => 'Destinatário diferente do tomador',
        };
    }
}
