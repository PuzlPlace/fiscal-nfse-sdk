<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkProviderCircuitStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;

final class WebhookEventVerifyTest extends FiscalNfseSdkTestCase
{
    private const NOW = 1790000000;

    private const ID = '01J9DDDDDDDDDDDDDDDDDDDDDD';

    /**
     * Assina como a API (`WebhookEventSignService`): v1, + base64(HMAC-SHA256(chave, id.ts.corpo)).
     */
    private function sign(string $id, int $timestamp, string $body, string $secret = self::WEBHOOK_SECRET): string
    {
        $key = base64_decode(substr($secret, strlen('whsec_')), true);

        return 'v1,'.base64_encode(hash_hmac('sha256', "{$id}.{$timestamp}.{$body}", (string) $key, true));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function body(string $type, array $data, string $id = self::ID): string
    {
        return (string) json_encode([
            'id' => $id,
            'type' => $type,
            'created_at' => '2026-09-30T13:42:19Z',
            'tp_amb' => '2',
            'data' => $data,
        ]);
    }

    private function input(string $body, ?string $signature = null, int $timestamp = self::NOW, string $id = self::ID): FiscalNfseSdkWebhookEventVerifyDto
    {
        return FiscalNfseSdkWebhookEventVerifyDto::fromHeaders($body, [
            'webhook-id' => [$id],
            'webhook-timestamp' => [(string) $timestamp],
            'webhook-signature' => [$signature ?? $this->sign($id, $timestamp, $body)],
        ]);
    }

    private function verify(FiscalNfseSdkWebhookEventVerifyDto $input, array $config = []): \Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyResultDto
    {
        return $this->makeClient($config, static fn (): int => self::NOW)->webhookEventVerify($input);
    }

    public function test_valid_nfse_webhook(): void
    {
        $body = $this->body('nfse.authorized', $this->fixture('nfse_view'));

        $event = $this->verify($this->input($body));

        self::assertTrue($event->isSuccess());
        self::assertSame([], $this->recorder->requests);
        self::assertSame(self::ID, $event->id);
        self::assertSame(FiscalNfseSdkWebhookEventTypeEnum::NFSE_AUTHORIZED, $event->typeEnum());
        self::assertSame(FiscalNfseSdkNfseStatusEnum::AUTHORIZED, $event->nfse()?->statusEnum());
        self::assertNull($event->certificate());
        self::assertNull($event->providerCircuit());
    }

    public function test_attention_required_brings_the_reason(): void
    {
        $body = $this->body('nfse.attention_required', [
            ...$this->fixture('nfse_view'),
            'status' => 'SENT',
            'attention' => ['reason' => 'RECOVERY_EXHAUSTED', 'message' => 'Consulta esgotada sem desfecho.'],
        ]);

        $event = $this->verify($this->input($body));

        self::assertSame(self::NFSE_ID, $event->nfse()?->public_id);
        self::assertSame('RECOVERY_EXHAUSTED', $event->nfse()?->attention?->reason);
    }

    public function test_other_event_types_have_typed_data(): void
    {
        $certificate = $this->verify($this->input($this->body('certificate.expiring', ['object' => 'certificate', 'threshold_days' => 7, 'days_remaining' => 6, 'status' => 'ACTIVE'])));
        $opened = $this->verify($this->input($this->body('provider.circuit_opened', [
            'provider' => 'nacional', 'tp_amb' => '1', 'circuit_status' => 'OPEN', 'opened_at' => '2026-09-30T14:00:00Z',
            'last_result_status' => 'NO_RESPONSE', 'last_http_status' => null,
        ])));
        $closed = $this->verify($this->input($this->body('provider.circuit_closed', [
            'provider' => 'nacional', 'tp_amb' => '1', 'circuit_status' => 'CLOSED', 'last_result_status' => 'SUCCESS', 'last_http_status' => 200,
        ])));
        $blocked = $this->verify($this->input($this->body('provider.issuer_blocked', [
            'provider' => 'nacional', 'issuer_id' => self::ISSUER_ID, 'cnpj_cpf' => '11222333000181', 'tp_amb' => '1',
            'http_status' => 429, 'blocked_until' => '2026-09-30T14:42:19Z',
        ])));

        self::assertSame(7, $certificate->certificate()?->threshold_days);
        self::assertNull($certificate->nfse());
        self::assertSame(FiscalNfseSdkProviderCircuitStatusEnum::OPEN, $opened->providerCircuit()?->circuitStatusEnum());
        self::assertSame(FiscalNfseSdkNfseProviderEnum::NACIONAL, $opened->providerCircuit()?->providerEnum());
        self::assertSame(200, $closed->providerCircuit()?->last_http_status);
        self::assertNull($closed->providerIssuerBlocked());
        self::assertSame('2026-09-30T14:42:19Z', $blocked->providerIssuerBlocked()?->blocked_until);
        self::assertSame(429, $blocked->providerIssuerBlocked()?->http_status);
        self::assertNull($blocked->providerCircuit());
    }

    public function test_test_event_and_unknown_type(): void
    {
        $test = $this->verify($this->input($this->body('webhook.test', ['message' => 'Teste'])));
        $unknown = $this->verify($this->input($this->body('nfse.something_new', [])));

        self::assertSame(FiscalNfseSdkWebhookEventTypeEnum::WEBHOOK_TEST, $test->typeEnum());
        self::assertSame('Teste', $test->data['message']);
        self::assertTrue($unknown->isSuccess());
        self::assertNull($unknown->typeEnum());
    }

    public function test_any_of_several_signatures_may_match(): void
    {
        $body = $this->body('nfse.canceled', []);
        $signature = 'v1,assinaturaAntiga= '.$this->sign(self::ID, self::NOW, $body);

        self::assertTrue($this->verify($this->input($body, $signature))->isSuccess());
    }

    public function test_wrong_signature_is_rejected(): void
    {
        $body = $this->body('nfse.canceled', []);
        $signature = $this->sign(self::ID, self::NOW, $body, 'whsec_'.base64_encode('outra-chave-de-24-bytes!'));

        $event = $this->verify($this->input($body, $signature));

        self::assertSame(FiscalNfseSdkErrorCodeEnum::WEBHOOK_INVALID, $event->getErrorCode());
        self::assertSame(401, $event->http_status);
        self::assertStringContainsString('assinatura', $event->error_message);
        self::assertNull($event->nfse());
    }

    public function test_tampered_body_is_rejected(): void
    {
        $body = $this->body('nfse.canceled', []);
        $signature = $this->sign(self::ID, self::NOW, $body);

        self::assertTrue($this->verify($this->input(str_replace('canceled', 'authorized', $body), $signature))->has_error);
    }

    public function test_old_timestamp_is_rejected(): void
    {
        $body = $this->body('nfse.canceled', []);
        $old = self::NOW - 301;

        $event = $this->verify($this->input($body, $this->sign(self::ID, $old, $body), $old));

        self::assertStringContainsString('tolerância', $event->error_message);
    }

    public function test_tolerance_is_configurable(): void
    {
        $body = $this->body('nfse.canceled', []);
        $old = self::NOW - 301;

        self::assertTrue($this->verify($this->input($body, $this->sign(self::ID, $old, $body), $old), ['webhook_tolerance' => 600])->isSuccess());
    }

    public function test_id_must_match_the_body(): void
    {
        $body = $this->body('nfse.canceled', [], '01J9FFFFFFFFFFFFFFFFFFFFFF');

        $event = $this->verify($this->input($body));

        self::assertStringContainsString('webhook-id', $event->error_message);
    }

    public function test_missing_headers_are_rejected(): void
    {
        $event = $this->verify(FiscalNfseSdkWebhookEventVerifyDto::fromHeaders('{}', []));

        self::assertSame(FiscalNfseSdkErrorCodeEnum::WEBHOOK_INVALID, $event->getErrorCode());
    }

    public function test_missing_secret_is_a_configuration_error(): void
    {
        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_WEBHOOK_SECRET');

        $this->verify($this->input('{}'), ['webhook_secret' => '']);
    }
}
