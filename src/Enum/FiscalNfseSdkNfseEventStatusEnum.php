<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Estado de um evento da NFS-e (cancelamento, cancelamento por substituição, ofícios).
 *
 * Espelho de `NfseEventStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseEventStatusEnum: string
{
    /** Pendente (aguardando o envio) */
    case PENDING = 'PENDING';

    /** Transmitido ao provedor */
    case SENT = 'SENT';

    /** Registrado */
    case REGISTERED = 'REGISTERED';

    /** Rejeitado */
    case REJECTED = 'REJECTED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente (aguardando o envio)',
            self::SENT => 'Transmitido ao provedor',
            self::REGISTERED => 'Registrado',
            self::REJECTED => 'Rejeitado',
        };
    }
}
