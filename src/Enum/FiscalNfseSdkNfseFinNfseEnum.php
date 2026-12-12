<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Finalidade da NFS-e (`finNFSe`).
 *
 * Espelho de `NfseFinNfseEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseFinNfseEnum: string
{
    /** Regular */
    case REGULAR = '0';

    /** Ajuste de crédito */
    case CREDIT_ADJUSTMENT = '1';

    /** Ajuste de débito */
    case DEBIT_ADJUSTMENT = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::REGULAR => 'Regular',
            self::CREDIT_ADJUSTMENT => 'Ajuste de crédito',
            self::DEBIT_ADJUSTMENT => 'Ajuste de débito',
        };
    }
}
