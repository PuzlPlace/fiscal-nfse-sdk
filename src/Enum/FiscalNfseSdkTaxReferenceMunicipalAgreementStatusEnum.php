<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Situação do convênio do município na parametrização municipal da NFS-e.
 *
 * Espelho de `MunicipalParameterAgreementEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkTaxReferenceMunicipalAgreementStatusEnum: string
{
    /** Municipio conveniado ao Sistema Nacional NFS-e */
    case ACTIVE = 'active';

    /** Municipio sem convenio */
    case INACTIVE = 'inactive';

    /** Situacao nao informada ou nao reconhecida */
    case UNKNOWN = 'unknown';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Municipio conveniado ao Sistema Nacional NFS-e',
            self::INACTIVE => 'Municipio sem convenio',
            self::UNKNOWN => 'Situacao nao informada ou nao reconhecida',
        };
    }
}
