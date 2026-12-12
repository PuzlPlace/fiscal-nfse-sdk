<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Motivo da não informação do NIF (`cNaoNIF`).
 *
 * Espelho de `NfseCNaoNifEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseCNaoNifEnum: string
{
    /** Não informado na nota de origem */
    case NOT_INFORMED_AT_ORIGIN = '0';

    /** Dispensado do NIF */
    case EXEMPT = '1';

    /** Não exigência do NIF */
    case NOT_REQUIRED = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_INFORMED_AT_ORIGIN => 'Não informado na nota de origem',
            self::EXEMPT => 'Dispensado do NIF',
            self::NOT_REQUIRED => 'Não exigência do NIF',
        };
    }
}
