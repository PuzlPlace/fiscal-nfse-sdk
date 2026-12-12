<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Situação de um certificado do emitente: só um fica `ACTIVE`.
 *
 * Espelho de `IssuerCertificateStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerCertificateStatusEnum: string
{
    /** Em uso para assinar e transmitir */
    case ACTIVE = 'ACTIVE';

    /** Substituido por um certificado mais novo */
    case REPLACED = 'REPLACED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Em uso para assinar e transmitir',
            self::REPLACED => 'Substituido por um certificado mais novo',
        };
    }
}
