<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookDeliveryStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventListFilterDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;

final class OtherOperationsTest extends FiscalNfseSdkTestCase
{
    public function test_webhook_events(): void
    {
        $event = [
            'public_id' => '01J9BBBBBBBBBBBBBBBBBBBBBB', 'event_type' => 'nfse.authorized', 'tp_amb' => '2',
            'occurred_at' => '2026-09-30T13:42:19Z', 'payload' => ['id' => '01J9BBBBBBBBBBBBBBBBBBBBBB', 'type' => 'nfse.authorized'],
            'last_delivery' => ['attempt' => 3, 'status' => 'FAILED', 'http_status' => 500, 'sent_at' => '2026-09-30T13:45:00Z'],
        ];
        $this->recorder->respondData(200, ['items' => [$event], 'has_next_page' => false, 'next_page' => '']);
        $this->recorder->respondData(200, ['webhook_id' => '01J9CCCCCCCCCCCCCCCCCCCCCC', 'http_status' => 204, 'duration_ms' => 87, 'succeeded' => true]);
        $this->recorder->respondData(202, [...$event, 'last_delivery' => ['attempt' => 17, 'status' => 'PENDING', 'http_status' => null, 'sent_at' => null]]);
        $client = $this->makeClient();

        $page = $client->webhookEventList(FiscalNfseSdkWebhookEventListFilterDto::from([
            'status' => FiscalNfseSdkWebhookDeliveryStatusEnum::FAILED,
            'event_type' => FiscalNfseSdkWebhookEventTypeEnum::PROVIDER_ISSUER_BLOCKED,
        ]));
        $test = $client->webhookEventTest();
        $redelivered = $client->webhookEventRedeliver('01J9BBBBBBBBBBBBBBBBBBBBBB');

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/webhook-events');
        self::assertSame(['event_type' => 'provider.issuer_blocked', 'status' => 'FAILED'], $this->recorder->requests[0]->queries);
        $this->assertApiRequest($this->recorder->requests[1], 'POST', '/fiscal/webhook-events/test');
        $this->assertApiRequest($this->recorder->requests[2], 'POST', '/fiscal/webhook-events/01J9BBBBBBBBBBBBBBBBBBBBBB/redeliver');

        self::assertSame(FiscalNfseSdkWebhookDeliveryStatusEnum::FAILED, $page->items[0]->last_delivery?->statusEnum());
        self::assertSame('nfse.authorized', $page->items[0]->payload['type']);
        self::assertTrue($test->test?->succeeded);
        self::assertSame(87, $test->test?->duration_ms);
        self::assertSame(17, $redelivered->event?->last_delivery?->attempt);
    }
}
