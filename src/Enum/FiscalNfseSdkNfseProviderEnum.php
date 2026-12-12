<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Provedor que emite a NFS-e do emitente: o Ambiente Nacional ou um provedor municipal direto.
 *
 * Espelho de `NfseProviderEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseProviderEnum: string
{
    /** Ambiente Nacional (Sefin Nacional / ADN) */
    case NACIONAL = 'nacional';

    /** Simulador. So em local/testing: o cadastro recusa fora disso */
    case FAKE = 'fake';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NACIONAL => 'Ambiente Nacional (Sefin Nacional / ADN)',
            self::FAKE => 'Simulador. So em local/testing: o cadastro recusa fora disso',
        };
    }
}
