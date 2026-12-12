<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventList\Gateways;

use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventListFilterDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventPageResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/webhook-events — 200 com a página (cursor) do outbox de webhooks.
 */
final class FiscalNfseSdkWebhookEventListGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events';

    public function execute(FiscalNfseSdkWebhookEventListFilterDto $filter): FiscalNfseSdkWebhookEventPageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkWebhookEventPageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfseSdkWebhookEventPageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
