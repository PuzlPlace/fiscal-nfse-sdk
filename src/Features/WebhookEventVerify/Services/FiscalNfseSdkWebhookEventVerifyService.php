<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Services;

use Closure;
use Puzl\PzDto\Exceptions\PzDtoException;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyResultDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;

/**
 * Verifica um webhook do Fiscal-nfse no padrão Standard Webhooks. Local, sem HTTP.
 *
 * 1. `webhook-timestamp` dentro da tolerância (proteção contra replay);
 * 2. `webhook-signature`: `v1,` + base64(HMAC-SHA256(chave, "{id}.{timestamp}.{corpo}")),
 *    com a chave = segredo sem `whsec_`, decodificado de base64. O header pode trazer várias
 *    assinaturas separadas por espaço (rotação de segredo); basta uma conferir;
 * 3. corpo JSON com `id` igual ao `webhook-id` e um `type`.
 *
 * As comparações são em tempo constante. O motivo da recusa vai só em `error_message`, para
 * log — o código é sempre `WEBHOOK_INVALID`.
 */
final class FiscalNfseSdkWebhookEventVerifyService
{
    private const SIGNATURE_VERSION = 'v1';

    /** @var Closure(): int */
    private readonly Closure $clock;

    /**
     * @param  (Closure(): int)|null  $clock  relógio em epoch; padrão `time()` (injetável em teste)
     */
    public function __construct(
        private readonly FiscalNfseSdkConfig $config,
        ?Closure $clock = null,
    ) {
        $this->clock = $clock ?? static fn (): int => time();
    }

    /**
     * @throws \Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException segredo ausente ou inválido
     */
    public function execute(FiscalNfseSdkWebhookEventVerifyDto $input): FiscalNfseSdkWebhookEventVerifyResultDto
    {
        $key = $this->config->webhookKey();

        if ($input->webhook_id === '' || $input->webhook_timestamp === '' || $input->webhook_signature === '') {
            return $this->invalid('headers webhook-id, webhook-timestamp e webhook-signature são obrigatórios.');
        }

        if (preg_match('/^\d{1,12}$/', $input->webhook_timestamp) !== 1) {
            return $this->invalid('webhook-timestamp não é um epoch válido.');
        }

        if (abs(($this->clock)() - (int) $input->webhook_timestamp) > $this->config->webhookTolerance) {
            return $this->invalid(sprintf('webhook-timestamp fora da tolerância de %d s.', $this->config->webhookTolerance));
        }

        $expected = base64_encode(hash_hmac(
            'sha256',
            $input->webhook_id.'.'.$input->webhook_timestamp.'.'.$input->body,
            $key,
            true,
        ));

        if (! $this->signatureMatches($input->webhook_signature, $expected)) {
            return $this->invalid('assinatura não confere.');
        }

        $payload = json_decode($input->body, true);

        if (! is_array($payload) || ! is_string($payload['type'] ?? null) || ! is_string($payload['id'] ?? null)) {
            return $this->invalid('corpo não é um evento do Fiscal-nfse.');
        }

        if (! hash_equals($input->webhook_id, $payload['id'])) {
            return $this->invalid('id do corpo diferente do webhook-id.');
        }

        try {
            return FiscalNfseSdkWebhookEventVerifyResultDto::from([
                'http_status' => 200,
                'id' => $payload['id'],
                'type' => $payload['type'],
                'created_at' => is_scalar($payload['created_at'] ?? null) ? (string) $payload['created_at'] : '',
                'tp_amb' => is_scalar($payload['tp_amb'] ?? null) ? (string) $payload['tp_amb'] : '',
                'data' => is_array($payload['data'] ?? null) ? $payload['data'] : [],
            ]);
        } catch (PzDtoException $exception) {
            return $this->invalid('corpo fora do formato: '.$exception->getMessage());
        }
    }

    private function signatureMatches(string $header, string $expected): bool
    {
        foreach (preg_split('/\s+/', trim($header)) ?: [] as $candidate) {
            [$version, $signature] = array_pad(explode(',', $candidate, 2), 2, '');

            if ($version === self::SIGNATURE_VERSION && hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function invalid(string $reason): FiscalNfseSdkWebhookEventVerifyResultDto
    {
        return FiscalNfseSdkWebhookEventVerifyResultDto::from([
            'has_error' => true,
            'error_code' => FiscalNfseSdkErrorCodeEnum::WEBHOOK_INVALID->value,
            'error_message' => 'FiscalNfseSdk: webhook recusado — '.$reason,
            'http_status' => FiscalNfseSdkErrorCodeEnum::WEBHOOK_INVALID->httpStatus(),
        ]);
    }
}
