<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo da chave do documento fiscal eletrônico (`dFeNacional/tipoChaveDFe`).
 *
 * Espelho de `NfseTipoChaveDfeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTipoChaveDfeEnum: string
{
    /** NFS-e */
    case NFSE = '1';

    /** NF-e */
    case NFE = '2';

    /** CT-e */
    case CTE = '3';

    /** Outro */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NFSE => 'NFS-e',
            self::NFE => 'NF-e',
            self::CTE => 'CT-e',
            self::OTHER => 'Outro',
        };
    }
}
