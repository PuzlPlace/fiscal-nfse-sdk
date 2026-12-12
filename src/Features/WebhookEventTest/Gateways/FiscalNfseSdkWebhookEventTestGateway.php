<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventTest\Gateways;

use Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos\FiscalNfseSdkWebhookTestResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/webhook-events/test — a API manda, na hora, um `webhook.test` assinado ao
 * webhook configurado e devolve o que o destino respondeu. Não grava nada.
 */
final class FiscalNfseSdkWebhookEventTestGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events/test';

    public function execute(): FiscalNfseSdkWebhookTestResultDto
    {
        $response = $this->request(self::ENDPOINT)->post();

        return $this->toResult(FiscalNfseSdkWebhookTestResultDto::class, $response, static fn (mixed $data): array => ['test' => $data]);
    }
}
