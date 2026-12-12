<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Regime especial de tributacao municipal do prestador (tag `prest/regTrib/regEspTrib`).
 *
 * Espelho de `IssuerRegEspTribEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkIssuerRegEspTribEnum: string
{
    /** Nenhum */
    case NONE = '0';

    /** Ato cooperado (cooperativa) */
    case COOPERATIVE = '1';

    /** Estimativa */
    case ESTIMATE = '2';

    /** Microempresa municipal */
    case MUNICIPAL_MICROCOMPANY = '3';

    /** Notário ou registrador */
    case NOTARY = '4';

    /** Profissional autônomo */
    case SELF_EMPLOYED = '5';

    /** Sociedade de profissionais */
    case PROFESSIONAL_SOCIETY = '6';

    /** Outros */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Nenhum',
            self::COOPERATIVE => 'Ato cooperado (cooperativa)',
            self::ESTIMATE => 'Estimativa',
            self::MUNICIPAL_MICROCOMPANY => 'Microempresa municipal',
            self::NOTARY => 'Notário ou registrador',
            self::SELF_EMPLOYED => 'Profissional autônomo',
            self::PROFESSIONAL_SOCIETY => 'Sociedade de profissionais',
            self::OTHER => 'Outros',
        };
    }
}
