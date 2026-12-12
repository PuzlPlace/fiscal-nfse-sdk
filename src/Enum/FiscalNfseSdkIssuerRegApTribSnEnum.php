<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Regime de apuracao dos tributos do Simples Nacional (tag `prest/regTrib/regApTribSN`) — so
 * ME/EPP (`opSimpNac` = 3, E0162).
 *
 * Espelho de `IssuerRegApTribSnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerRegApTribSnEnum: string
{
    /** Tributos federais e municipal pelo Simples Nacional */
    case SIMPLES_NACIONAL = '1';

    /** Federais pelo Simples Nacional e ISSQN por fora */
    case ISSQN_OUTSIDE_SN = '2';

    /** Federais e municipal por fora do Simples Nacional */
    case OUTSIDE_SN = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SIMPLES_NACIONAL => 'Tributos federais e municipal pelo Simples Nacional',
            self::ISSQN_OUTSIDE_SN => 'Federais pelo Simples Nacional e ISSQN por fora',
            self::OUTSIDE_SN => 'Federais e municipal por fora do Simples Nacional',
        };
    }
}
