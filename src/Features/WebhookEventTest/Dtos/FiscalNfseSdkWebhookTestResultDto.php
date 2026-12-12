<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;

/**
 * Resultado de `webhookEventTest()`. `has_error` só fala da chamada à API (webhook desligado
 * ou mal configurado no Fiscal-nfse → 409); o que o SEU endpoint respondeu está em `test`.
 */
final class FiscalNfseSdkWebhookTestResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkWebhookTestViewDto $test = null;
}
