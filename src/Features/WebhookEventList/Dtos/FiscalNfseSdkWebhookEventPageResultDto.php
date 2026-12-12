<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkPageResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook\FiscalNfseSdkWebhookEventViewDto;

/**
 * Página de `webhookEventList()`.
 */
final class FiscalNfseSdkWebhookEventPageResultDto extends FiscalNfseSdkPageResultDto
{
    /** @var array<int, FiscalNfseSdkWebhookEventViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkWebhookEventViewDto::class)]
    public array $items = [];
}
