<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkWebhookEventTypeEnum;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse\FiscalNfseSdkNfseViewDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook\FiscalNfseSdkWebhookCertificateDataDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook\FiscalNfseSdkWebhookProviderCircuitDataDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook\FiscalNfseSdkWebhookProviderIssuerBlockedDataDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;
use Puzl\PzDto\Exceptions\PzDtoException;

/**
 * Webhook verificado (`webhookEventVerify()`): o corpo `{id, type, created_at, tp_amb, data}`
 * já conferido contra a assinatura.
 *
 * Entrega é "pelo menos uma vez" e sem ordem garantida:
 *
 * - descarte repetidos pelo `id` (= header `webhook-id`, igual em toda reentrega);
 * - ordene pelo `created_at` ou, na dúvida, consulte o estado atual (`nfseFind()`). O GET é
 *   sempre a fonte da verdade.
 *
 * O `data` muda por tipo. Os acessores abaixo o devolvem tipado (ou `null` quando o tipo não
 * é aquele):
 *
 * | Tipo                       | Acessor                                                  |
 * |----------------------------|----------------------------------------------------------|
 * | `nfse.*`                   | `nfse()`. No `nfse.attention_required`, `nfse()->attention` |
 * | `certificate.*`            | `certificate()`                                          |
 * | `provider.circuit_*`       | `providerCircuit()`                                      |
 * | `provider.issuer_blocked`  | `providerIssuerBlocked()`                                |
 * | `webhook.test`             | `data['message']`                                        |
 */
final class FiscalNfseSdkWebhookEventVerifyResultDto extends FiscalNfseSdkResultDto
{
    /** Id do evento (ULID) — chave de idempotência do seu lado. */
    public string $id = '';

    /** Valor de FiscalNfseSdkWebhookEventTypeEnum. Use `typeEnum()`. */
    public string $type = '';

    /** Momento do fato, UTC `AAAA-MM-DDThh:mm:ssZ`. */
    public string $created_at = '';

    /** Valor de FiscalNfseSdkTpAmbEnum. Use `tpAmbEnum()`. */
    public string $tp_amb = '';

    /**
     * O recurso do evento, como a API o publicou.
     *
     * @var array<string, mixed>
     */
    public array $data = [];

    /** `null` para um tipo que esta versão do SDK não conhece: responda 2xx e ignore. */
    public function typeEnum(): ?FiscalNfseSdkWebhookEventTypeEnum
    {
        return FiscalNfseSdkWebhookEventTypeEnum::tryFrom($this->type);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    /** A NFS-e, nos eventos `nfse.*`: o mesmo objeto de `nfseFind()`. */
    public function nfse(): ?FiscalNfseSdkNfseViewDto
    {
        return $this->dataAs('nfse.', FiscalNfseSdkNfseViewDto::class);
    }

    public function certificate(): ?FiscalNfseSdkWebhookCertificateDataDto
    {
        return $this->dataAs('certificate.', FiscalNfseSdkWebhookCertificateDataDto::class);
    }

    public function providerCircuit(): ?FiscalNfseSdkWebhookProviderCircuitDataDto
    {
        return $this->dataAs('provider.circuit_', FiscalNfseSdkWebhookProviderCircuitDataDto::class);
    }

    public function providerIssuerBlocked(): ?FiscalNfseSdkWebhookProviderIssuerBlockedDataDto
    {
        return $this->dataAs('provider.issuer_blocked', FiscalNfseSdkWebhookProviderIssuerBlockedDataDto::class);
    }

    /**
     * @template T of FiscalNfseSdkDto
     *
     * @param  class-string<T>  $class
     * @return T|null
     */
    private function dataAs(string $typePrefix, string $class): ?FiscalNfseSdkDto
    {
        if ($this->has_error || ! str_starts_with($this->type, $typePrefix)) {
            return null;
        }

        try {
            return $class::from($this->data);
        } catch (PzDtoException) {
            return null;
        }
    }
}
