<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Situacao do prestador perante o Simples Nacional (tag `prest/regTrib/opSimpNac`, TSOpSimpNac).
 *
 * Espelho de `IssuerOpSimpNacEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerOpSimpNacEnum: string
{
    /** Não optante */
    case NOT_OPTANT = '1';

    /** Optante - Microempreendedor Individual (MEI) */
    case MEI = '2';

    /** Optante - Microempresa ou Empresa de Pequeno Porte (ME/EPP) */
    case ME_EPP = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_OPTANT => 'Não optante',
            self::MEI => 'Optante - Microempreendedor Individual (MEI)',
            self::ME_EPP => 'Optante - Microempresa ou Empresa de Pequeno Porte (ME/EPP)',
        };
    }
}
