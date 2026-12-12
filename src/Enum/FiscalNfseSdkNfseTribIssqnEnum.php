<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tributação do ISSQN (`tribISSQN`).
 *
 * Espelho de `NfseTribIssqnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTribIssqnEnum: string
{
    /** Operação tributável */
    case TAXABLE = '1';

    /** Imunidade */
    case IMMUNITY = '2';

    /** Exportação de serviço */
    case EXPORT = '3';

    /** Não incidência */
    case NON_INCIDENCE = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXABLE => 'Operação tributável',
            self::IMMUNITY => 'Imunidade',
            self::EXPORT => 'Exportação de serviço',
            self::NON_INCIDENCE => 'Não incidência',
        };
    }
}
