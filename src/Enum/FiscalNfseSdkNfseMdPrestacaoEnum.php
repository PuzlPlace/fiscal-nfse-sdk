<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Modo de prestação do serviço no comércio exterior (`comExt/mdPrestacao`).
 *
 * Espelho de `NfseMdPrestacaoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseMdPrestacaoEnum: string
{
    /** Desconhecido */
    case UNKNOWN = '0';

    /** Transfronteiriço */
    case CROSS_BORDER = '1';

    /** Consumo no Brasil */
    case CONSUMPTION_IN_BRAZIL = '2';

    /** Movimento temporário de pessoas físicas */
    case TEMPORARY_MOVEMENT = '3';

    /** Consumo no exterior */
    case CONSUMPTION_ABROAD = '4';

    /** Consumo concomitante no território nacional e no exterior */
    case CONCURRENT_CONSUMPTION = '5';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::UNKNOWN => 'Desconhecido',
            self::CROSS_BORDER => 'Transfronteiriço',
            self::CONSUMPTION_IN_BRAZIL => 'Consumo no Brasil',
            self::TEMPORARY_MOVEMENT => 'Movimento temporário de pessoas físicas',
            self::CONSUMPTION_ABROAD => 'Consumo no exterior',
            self::CONCURRENT_CONSUMPTION => 'Consumo concomitante no território nacional e no exterior',
        };
    }
}
