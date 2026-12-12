<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Enum;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use PHPUnit\Framework\TestCase;

final class FiscalNfseSdkErrorCodeEnumTest extends TestCase
{
    public function test_every_case_has_status_and_label(): void
    {
        foreach (FiscalNfseSdkErrorCodeEnum::cases() as $case) {
            self::assertGreaterThanOrEqual(400, $case->httpStatus(), $case->name);
            self::assertNotSame('', $case->label(), $case->name);
            // Erro do cliente e erro retentável não se sobrepõem.
            self::assertFalse($case->isClientFault() && $case->isRetryable(), $case->name);
        }
    }

    public function test_catalog_codes_match_the_api(): void
    {
        self::assertSame(409, FiscalNfseSdkErrorCodeEnum::from('FNS-2001')->httpStatus());
        self::assertSame(422, FiscalNfseSdkErrorCodeEnum::from('FNS-3001')->httpStatus());
        self::assertSame(503, FiscalNfseSdkErrorCodeEnum::from('FNS-6001')->httpStatus());
        self::assertSame(406, FiscalNfseSdkErrorCodeEnum::from('BUSINESS_ERROR')->httpStatus());
        self::assertSame(422, FiscalNfseSdkErrorCodeEnum::from('FNS-5002')->httpStatus());
        self::assertTrue(FiscalNfseSdkErrorCodeEnum::PROVIDER_UNAVAILABLE->isRetryable());
    }

    public function test_include_values_are_the_api_whitelist(): void
    {
        self::assertSame(
            ['nfse_items', 'nfse_events'],
            array_map(static fn (FiscalNfseSdkNfseIncludeEnum $case): string => $case->value, FiscalNfseSdkNfseIncludeEnum::cases()),
        );
    }

    public function test_webhook_types_include_the_test_event(): void
    {
        self::assertSame(FiscalNfseSdkWebhookEventTypeEnum::WEBHOOK_TEST, FiscalNfseSdkWebhookEventTypeEnum::from('webhook.test'));
        self::assertCount(15, FiscalNfseSdkWebhookEventTypeEnum::cases());
    }
}
