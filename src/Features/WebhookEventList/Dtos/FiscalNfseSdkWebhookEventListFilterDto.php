<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookDeliveryStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Filtro de `webhookEventList()` — o outbox de webhooks, do mais novo para o mais antigo,
 * paginado por cursor. É por aqui que se recupera um aviso perdido.
 */
final class FiscalNfseSdkWebhookEventListFilterDto extends FiscalNfseSdkInputDto
{
    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Cursor: o `next_page` da página anterior. */
    #[PzLength(max: 1024)]
    public ?string $page = null;

    /** `WEBHOOK_TEST` não entra no outbox: filtrar por ele devolve 422. */
    public ?FiscalNfseSdkWebhookEventTypeEnum $event_type = null;

    public ?FiscalNfseSdkTpAmbEnum $tp_amb = null;

    /** Status da ÚLTIMA tentativa de entrega. */
    public ?FiscalNfseSdkWebhookDeliveryStatusEnum $status = null;

    /** `occurred_at` a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $from = null;

    /** `occurred_at` até, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $to = null;
}
