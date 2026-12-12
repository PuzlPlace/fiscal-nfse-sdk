<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookDeliveryStatusEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Tentativa de entrega de um webhook.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `WebhookEventLastDeliveryDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkWebhookDeliveryViewDto extends FiscalNfseSdkDto
{
    /**
     * Número da tentativa: 1..16 automáticas (backoff: imediato, 1 min, 5 min, 15 min, 30 min, 1 h, 2
     * h, 4 h, 8 h e depois a cada 8 h, ~72 h) e até 32 com os reenvios manuais.
     */
    public ?int $attempt = null;

    /**
     * PENDING = agendada; SUCCEEDED = 2xx; FAILED = não-2xx/timeout, haverá nova tentativa; EXHAUSTED
     * = última tentativa falhou (reenvio manual: POST
     * /api/fiscal/webhook-events/{public_id}/redeliver).
     *
     * Valor de FiscalNfseSdkWebhookDeliveryStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /** Status HTTP devolvido pelo cliente (NULL = timeout/erro de rede). */
    public ?int $http_status = null;

    /** UTC `Y-m-d\TH:i:s\Z` (`2026-09-25T10:42:15Z`); nulo enquanto nao saiu. */
    public ?string $sent_at = null;

    public function statusEnum(): ?FiscalNfseSdkWebhookDeliveryStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkWebhookDeliveryStatusEnum::tryFrom($this->status);
    }
}
