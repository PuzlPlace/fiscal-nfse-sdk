<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo de emissão da NFS-e (`tpEmis`).
 *
 * Espelho de `NfseTpEmisEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpEmisEnum: string
{
    /** Modelo nacional */
    case NATIONAL_MODEL = '1';

    /** Transcrita do leiaute municipal */
    case TRANSCRIBED = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NATIONAL_MODEL => 'Modelo nacional',
            self::TRANSCRIBED => 'Transcrita do leiaute municipal',
        };
    }
}
