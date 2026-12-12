<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Gateways;

use Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfseSdkWebhookEventResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/webhook-events/{public_id}/redeliver — 202 com o evento e a nova tentativa.
 */
final class FiscalNfseSdkWebhookEventRedeliverGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events/%s/redeliver';

    public function execute(string $publicId): FiscalNfseSdkWebhookEventResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfseSdkWebhookEventResultDto::class, $response, static fn (mixed $data): array => ['event' => $data]);
    }
}
