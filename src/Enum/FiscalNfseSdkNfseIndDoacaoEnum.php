<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Operação de doação (NT 009) (`IBSCBS/indDoacao`).
 *
 * Espelho de `NfseIndDoacaoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseIndDoacaoEnum: string
{
    /** Não */
    case NO = '0';

    /** Sim */
    case YES = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NO => 'Não',
            self::YES => 'Sim',
        };
    }
}
