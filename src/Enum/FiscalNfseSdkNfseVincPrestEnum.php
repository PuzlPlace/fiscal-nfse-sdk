<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Vínculo entre as partes no comércio exterior (`comExt/vincPrest`).
 *
 * Espelho de `NfseVincPrestEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseVincPrestEnum: string
{
    /** Sem vínculo */
    case NONE = '0';

    /** Controlada */
    case CONTROLLED = '1';

    /** Controladora */
    case CONTROLLING = '2';

    /** Coligada */
    case AFFILIATED = '3';

    /** Matriz */
    case HEADQUARTERS = '4';

    /** Filial ou sucursal */
    case BRANCH = '5';

    /** Outro vínculo */
    case OTHER = '6';

    /** Desconhecido */
    case UNKNOWN = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Sem vínculo',
            self::CONTROLLED => 'Controlada',
            self::CONTROLLING => 'Controladora',
            self::AFFILIATED => 'Coligada',
            self::HEADQUARTERS => 'Matriz',
            self::BRANCH => 'Filial ou sucursal',
            self::OTHER => 'Outro vínculo',
            self::UNKNOWN => 'Desconhecido',
        };
    }
}
