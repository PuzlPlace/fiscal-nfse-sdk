<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do certificado digital.
 *
 * Espelho de `IssuerCertificateTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerCertificateTypeEnum: string
{
    /** A1: arquivo PFX, guardado cifrado pela API */
    case A1 = 'A1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::A1 => 'A1: arquivo PFX, guardado cifrado pela API',
        };
    }
}
