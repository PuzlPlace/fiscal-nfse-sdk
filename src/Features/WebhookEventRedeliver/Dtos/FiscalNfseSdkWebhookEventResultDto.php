<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook\FiscalNfseSdkWebhookEventViewDto;

/**
 * Resultado de `webhookEventRedeliver()`: o evento com a nova tentativa (`PENDING`) em
 * `last_delivery`. O aviso sai idêntico ao original (mesmo `webhook-id` e corpo), com
 * assinatura e timestamp novos.
 */
final class FiscalNfseSdkWebhookEventResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkWebhookEventViewDto $event = null;
}
