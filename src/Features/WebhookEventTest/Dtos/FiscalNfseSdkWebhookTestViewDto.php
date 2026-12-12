<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Resultado do envio de teste: o que o seu endpoint respondeu. `succeeded = false` não é erro da
 * API.
 *
 * Espelho de `WebhookEventTestDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkWebhookTestViewDto extends FiscalNfseSdkDto
{
    public ?string $webhook_id = null;

    public ?int $http_status = null;

    public ?int $duration_ms = null;

    public ?bool $succeeded = null;
}
