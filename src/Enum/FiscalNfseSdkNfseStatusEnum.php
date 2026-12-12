<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Estado da NFS-e na API: `PENDING → SIGNED → SENT → AUTHORIZED | REJECTED`, mais cancelamento,
 * substituição, bloqueio por ofício e descarte.
 *
 * Espelho de `NfseStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseStatusEnum: string
{
    /** Pendente (numerada, aguardando o envio) */
    case PENDING = 'PENDING';

    /** DPS assinada, ainda não transmitida */
    case SIGNED = 'SIGNED';

    /** Transmitida ao provedor */
    case SENT = 'SENT';

    /** Em consulta (sem retorno conclusivo do provedor) */
    case IN_QUERY = 'IN_QUERY';

    /** Autorizada */
    case AUTHORIZED = 'AUTHORIZED';

    /** Rejeitada */
    case REJECTED = 'REJECTED';

    /** Descartada (desistência; o número fica sem uso) */
    case DISCARDED = 'DISCARDED';

    /** Cancelada */
    case CANCELED = 'CANCELED';

    /** Substituída */
    case SUBSTITUTED = 'SUBSTITUTED';

    /** Bloqueada por ofício */
    case BLOCKED = 'BLOCKED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente (numerada, aguardando o envio)',
            self::SIGNED => 'DPS assinada, ainda não transmitida',
            self::SENT => 'Transmitida ao provedor',
            self::IN_QUERY => 'Em consulta (sem retorno conclusivo do provedor)',
            self::AUTHORIZED => 'Autorizada',
            self::REJECTED => 'Rejeitada',
            self::DISCARDED => 'Descartada (desistência; o número fica sem uso)',
            self::CANCELED => 'Cancelada',
            self::SUBSTITUTED => 'Substituída',
            self::BLOCKED => 'Bloqueada por ofício',
        };
    }
}
