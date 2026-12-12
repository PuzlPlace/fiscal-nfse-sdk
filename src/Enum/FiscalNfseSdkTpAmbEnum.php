<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Ambiente da NFS-e (`tpAmb`): 1 produção, 2 homologação (produção restrita).
 *
 * Espelho de `TpAmbEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkTpAmbEnum: string
{
    /** Producao */
    case PRODUCTION = '1';

    /** Homologacao */
    case HOMOLOGATION = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PRODUCTION => 'Producao',
            self::HOMOLOGATION => 'Homologacao',
        };
    }
}
