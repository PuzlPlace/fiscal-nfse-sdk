<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Grupo da NFS-e referenciada (não é tag) (`gRefNFSe | gPagAntecipado`).
 *
 * Espelho de `NfseReferencedDocumentKindEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseReferencedDocumentKindEnum: string
{
    /** NFS-e referenciada */
    case REF_NFSE = 'REF_NFSE';

    /** NFS-e de pagamento antecipado */
    case PREPAID = 'PREPAID';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::REF_NFSE => 'NFS-e referenciada',
            self::PREPAID => 'NFS-e de pagamento antecipado',
        };
    }
}
