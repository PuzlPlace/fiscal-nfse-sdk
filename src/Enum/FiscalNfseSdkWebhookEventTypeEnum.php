<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo do evento de webhook (`type` do corpo e filtro `event_type` da listagem).
 *
 * Espelho de `WebhookEventTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkWebhookEventTypeEnum: string
{
    /** NFS-e autorizada (gerada pelo provedor da nota) */
    case NFSE_AUTHORIZED = 'nfse.authorized';

    /** DPS rejeitada pelo provedor (ou recusada antes do envio) */
    case NFSE_REJECTED = 'nfse.rejected';

    /** NFS-e rejeitada descartada pelo integrador (o numero da DPS fica sem uso) */
    case NFSE_DISCARDED = 'nfse.discarded';

    /** NFS-e cancelada (101101, 305101 ou 105104) */
    case NFSE_CANCELED = 'nfse.canceled';

    /** Pedido de cancelamento rejeitado pelo provedor */
    case NFSE_CANCELLATION_REJECTED = 'nfse.cancellation_rejected';

    /** NFS-e substituida por outra (105102) */
    case NFSE_SUBSTITUTED = 'nfse.substituted';

    /** NFS-e bloqueada por oficio (305102) */
    case NFSE_BLOCKED = 'nfse.blocked';

    /** NFS-e desbloqueada por oficio (305103) */
    case NFSE_UNBLOCKED = 'nfse.unblocked';

    /** NFS-e sem desfecho automatico (recuperacao esgotada, ESCALATE, orfa...): exige acao */
    case NFSE_ATTENTION_REQUIRED = 'nfse.attention_required';

    /** Certificado digital perto do vencimento */
    case CERTIFICATE_EXPIRING = 'certificate.expiring';

    /** Certificado digital vencido */
    case CERTIFICATE_EXPIRED = 'certificate.expired';

    /** Disjuntor de um provedor aberto no ambiente (`data.provider`) */
    case PROVIDER_CIRCUIT_OPENED = 'provider.circuit_opened';

    /** Disjuntor de um provedor fechado no ambiente (`data.provider`) */
    case PROVIDER_CIRCUIT_CLOSED = 'provider.circuit_closed';

    /** Prestador bloqueado depois de HTTP 429 do provedor: chamadas suspensas por `nfse.providers.*.block_minutes` */
    case PROVIDER_ISSUER_BLOCKED = 'provider.issuer_blocked';

    /** Evento de teste (POST webhook-events/test). Nunca entra no outbox */
    case WEBHOOK_TEST = 'webhook.test';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NFSE_AUTHORIZED => 'NFS-e autorizada (gerada pelo provedor da nota)',
            self::NFSE_REJECTED => 'DPS rejeitada pelo provedor (ou recusada antes do envio)',
            self::NFSE_DISCARDED => 'NFS-e rejeitada descartada pelo integrador (o numero da DPS fica sem uso)',
            self::NFSE_CANCELED => 'NFS-e cancelada (101101, 305101 ou 105104)',
            self::NFSE_CANCELLATION_REJECTED => 'Pedido de cancelamento rejeitado pelo provedor',
            self::NFSE_SUBSTITUTED => 'NFS-e substituida por outra (105102)',
            self::NFSE_BLOCKED => 'NFS-e bloqueada por oficio (305102)',
            self::NFSE_UNBLOCKED => 'NFS-e desbloqueada por oficio (305103)',
            self::NFSE_ATTENTION_REQUIRED => 'NFS-e sem desfecho automatico (recuperacao esgotada, ESCALATE, orfa...): exige acao',
            self::CERTIFICATE_EXPIRING => 'Certificado digital perto do vencimento',
            self::CERTIFICATE_EXPIRED => 'Certificado digital vencido',
            self::PROVIDER_CIRCUIT_OPENED => 'Disjuntor de um provedor aberto no ambiente (`data.provider`)',
            self::PROVIDER_CIRCUIT_CLOSED => 'Disjuntor de um provedor fechado no ambiente (`data.provider`)',
            self::PROVIDER_ISSUER_BLOCKED => 'Prestador bloqueado depois de HTTP 429 do provedor: chamadas suspensas por `nfse.providers.*.block_minutes`',
            self::WEBHOOK_TEST => 'Evento de teste (POST webhook-events/test). Nunca entra no outbox',
        };
    }
}
