<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Operação de uso ou consumo pessoal (art. 57 LC 214) (`IBSCBS/indFinal`).
 *
 * Espelho de `NfseIndFinalEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseIndFinalEnum: string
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
