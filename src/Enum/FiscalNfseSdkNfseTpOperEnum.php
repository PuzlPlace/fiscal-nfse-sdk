<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo da operação com ente governamental ou imóvel (`IBSCBS/tpOper`).
 *
 * Espelho de `NfseTpOperEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseTpOperEnum: string
{
    /** Fornecimento com pagamento posterior */
    case SUPPLY_LATER_PAYMENT = '1';

    /** Recebimento do pagamento com fornecimento já realizado */
    case PAYMENT_SUPPLY_DONE = '2';

    /** Fornecimento com pagamento já realizado */
    case SUPPLY_PAYMENT_DONE = '3';

    /** Recebimento do pagamento com fornecimento posterior */
    case PAYMENT_LATER_SUPPLY = '4';

    /** Fornecimento e recebimento concomitantes */
    case CONCURRENT = '5';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SUPPLY_LATER_PAYMENT => 'Fornecimento com pagamento posterior',
            self::PAYMENT_SUPPLY_DONE => 'Recebimento do pagamento com fornecimento já realizado',
            self::SUPPLY_PAYMENT_DONE => 'Fornecimento com pagamento já realizado',
            self::PAYMENT_LATER_SUPPLY => 'Recebimento do pagamento com fornecimento posterior',
            self::CONCURRENT => 'Fornecimento e recebimento concomitantes',
        };
    }
}
