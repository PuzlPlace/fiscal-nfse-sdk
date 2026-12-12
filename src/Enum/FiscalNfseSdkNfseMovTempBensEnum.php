<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Vínculo da operação à movimentação temporária de bens (`comExt/movTempBens`).
 *
 * Espelho de `NfseMovTempBensEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseMovTempBensEnum: string
{
    /** Desconhecido */
    case UNKNOWN = '0';

    /** Não */
    case NO = '1';

    /** Vinculada à declaração de importação */
    case IMPORT_DECLARATION = '2';

    /** Vinculada à declaração de exportação */
    case EXPORT_DECLARATION = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::UNKNOWN => 'Desconhecido',
            self::NO => 'Não',
            self::IMPORT_DECLARATION => 'Vinculada à declaração de importação',
            self::EXPORT_DECLARATION => 'Vinculada à declaração de exportação',
        };
    }
}
