<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Webhook recebido do Fiscal-nfse — entrada de `webhookEventVerify()`.
 *
 * O corpo precisa ser o BRUTO, byte a byte como chegou (`$request->getContent()`): a
 * assinatura é calculada sobre ele, e um `json_encode($request->all())` muda espaços, ordem e
 * escapes e derruba a verificação.
 *
 * ```php
 * FiscalNfseSdkWebhookEventVerifyDto::fromHeaders($request->getContent(), $request->headers->all());
 * ```
 */
final class FiscalNfseSdkWebhookEventVerifyDto extends FiscalNfseSdkInputDto
{
    /** Corpo bruto da requisição. */
    public string $body = '';

    /** Header `webhook-id` (= `id` do corpo; se repete nas reentregas). */
    public string $webhook_id = '';

    /** Header `webhook-timestamp` (epoch, em segundos, do envio). */
    public string $webhook_timestamp = '';

    /** Header `webhook-signature` (`v1,{base64}`; pode trazer várias, separadas por espaço). */
    public string $webhook_signature = '';

    /**
     * Monta a partir do corpo e dos headers, no formato que o framework tiver: `['webhook-id'
     * => 'x']` ou `['webhook-id' => ['x']]` (o `$request->headers->all()` do Laravel), com
     * qualquer caixa no nome.
     *
     * @param  array<string, string|array<int, string|null>|null>  $headers
     */
    public static function fromHeaders(string $body, array $headers): self
    {
        $normalized = [];
        foreach ($headers as $name => $value) {
            $first = is_array($value) ? reset($value) : $value;
            $normalized[strtolower((string) $name)] = is_scalar($first) ? (string) $first : '';
        }

        $dto = new self();
        $dto->body = $body;
        $dto->webhook_id = $normalized['webhook-id'] ?? '';
        $dto->webhook_timestamp = $normalized['webhook-timestamp'] ?? '';
        $dto->webhook_signature = $normalized['webhook-signature'] ?? '';

        return $dto;
    }

    /**
     * Sem o corpo inteiro: `toArray()` costuma terminar em log, e o corpo de uma NFS-e é grande.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'body' => sprintf('(%d bytes)', strlen($this->body)),
            'webhook_id' => $this->webhook_id,
            'webhook_timestamp' => $this->webhook_timestamp,
            'webhook_signature' => $this->webhook_signature === '' ? '' : '********',
        ];
    }
}
