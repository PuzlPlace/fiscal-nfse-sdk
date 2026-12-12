<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Compartilhar a NFS-e com a SECEX/MDIC (`comExt/mdic`).
 *
 * Espelho de `NfseMdicEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseMdicEnum: string
{
    /** Não enviar ao MDIC */
    case DO_NOT_SEND = '0';

    /** Enviar ao MDIC */
    case SEND = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::DO_NOT_SEND => 'Não enviar ao MDIC',
            self::SEND => 'Enviar ao MDIC',
        };
    }
}
