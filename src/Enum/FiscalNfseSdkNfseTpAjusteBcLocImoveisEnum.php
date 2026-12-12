<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do ajuste da BC do IBS/CBS na locação de imóveis
 * (`gAjusteBCLocImoveis/tpAjusteBCLocImoveis`).
 *
 * Espelho de `NfseTpAjusteBcLocImoveisEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpAjusteBcLocImoveisEnum: string
{
    /** Tributos incidentes sobre o aluguel (IPTU) */
    case TAXES = '01';

    /** Emolumentos */
    case EMOLUMENTS = '02';

    /** Condomínio */
    case CONDOMINIUM = '03';

    /** Redutor social */
    case SOCIAL_REDUCER = '04';

    /** Outras */
    case OTHER = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXES => 'Tributos incidentes sobre o aluguel (IPTU)',
            self::EMOLUMENTS => 'Emolumentos',
            self::CONDOMINIUM => 'Condomínio',
            self::SOCIAL_REDUCER => 'Redutor social',
            self::OTHER => 'Outras',
        };
    }
}
