<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Aviso de um item de `taxReferenceResolve()`: dado que a resolução não encontrou ou simulou.
 *
 * Espelho de `DatasetResolveWarningEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkTaxReferenceResolveWarningEnum: string
{
    /** Sem aliquota de CBS/IBS vigente para algum ente na data */
    case IBS_CBS_RATE_NOT_FOUND = 'IBS_CBS_RATE_NOT_FOUND';

    /** Alguma aliquota usada e simulada (lei do ente ainda nao publicada) */
    case IBS_CBS_RATE_SIMULATED = 'IBS_CBS_RATE_SIMULATED';

    /** cClassTrib informado inexistente ou fora de vigencia na data */
    case CCLASSTRIB_NOT_FOUND = 'CCLASSTRIB_NOT_FOUND';

    /** cTribNac informado inexistente ou fora de vigencia na data */
    case NFSE_SERVICE_NOT_FOUND = 'NFSE_SERVICE_NOT_FOUND';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::IBS_CBS_RATE_NOT_FOUND => 'Sem aliquota de CBS/IBS vigente para algum ente na data',
            self::IBS_CBS_RATE_SIMULATED => 'Alguma aliquota usada e simulada (lei do ente ainda nao publicada)',
            self::CCLASSTRIB_NOT_FOUND => 'cClassTrib informado inexistente ou fora de vigencia na data',
            self::NFSE_SERVICE_NOT_FOUND => 'cTribNac informado inexistente ou fora de vigencia na data',
        };
    }
}
