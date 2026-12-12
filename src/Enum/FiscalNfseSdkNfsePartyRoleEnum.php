<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Papel da parte na NFS-e (grupo do XML; não é tag) (`prest | toma | interm | dest`).
 *
 * Espelho de `NfsePartyRoleEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfsePartyRoleEnum: string
{
    /** Prestador */
    case PROVIDER = 'PROVIDER';

    /** Tomador */
    case TAKER = 'TAKER';

    /** Intermediário */
    case INTERMEDIARY = 'INTERMEDIARY';

    /** Destinatário */
    case RECIPIENT = 'RECIPIENT';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PROVIDER => 'Prestador',
            self::TAKER => 'Tomador',
            self::INTERMEDIARY => 'Intermediário',
            self::RECIPIENT => 'Destinatário',
        };
    }
}
