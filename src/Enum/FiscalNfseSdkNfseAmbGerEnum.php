<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Ambiente gerador da NFS-e (`ambGer`).
 *
 * Espelho de `NfseAmbGerEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseAmbGerEnum: string
{
    /** Sistema próprio do município */
    case MUNICIPALITY = '1';

    /** Sefin Nacional */
    case SEFIN = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MUNICIPALITY => 'Sistema próprio do município',
            self::SEFIN => 'Sefin Nacional',
        };
    }
}
