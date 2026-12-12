<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Evento do outbox de webhooks com a última tentativa de entrega. `payload` é o corpo exato que o
 * webhook leva.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `WebhookEventListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkWebhookEventViewDto extends FiscalNfseSdkDto
{
    /**
     * ULID do evento = header webhook-id = campo "id" do envelope. O MESMO em todas as tentativas: o
     * cliente deduplica por ele (entrega at-least-once).
     */
    public ?string $public_id = null;

    /**
     * Tipo do evento (WebhookEventTypeEnum). nfse.* exige nfse_id; certificate.* exige
     * issuer_certificate_id; provider.* é do ambiente (provider.issuer_blocked leva issuer_id).
     * Validado na Entity.
     *
     * Valor de FiscalNfseSdkWebhookEventTypeEnum; use `eventTypeEnum()`.
     */
    public ?string $event_type = null;

    /**
     * [tpAmb] Ambiente em que o fato ocorreu: 1=Produção; 2=Homologação.
     *
     * Valor de FiscalNfseSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /** UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $occurred_at = null;

    /** Corpo JSON do webhook (`{id, type, created_at, tp_amb, data}`) — estrutura livre por tipo. */
    public array $payload = [];

    public ?FiscalNfseSdkWebhookDeliveryViewDto $last_delivery = null;

    public function eventTypeEnum(): ?FiscalNfseSdkWebhookEventTypeEnum
    {
        return $this->event_type === null ? null : FiscalNfseSdkWebhookEventTypeEnum::tryFrom($this->event_type);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }
}
