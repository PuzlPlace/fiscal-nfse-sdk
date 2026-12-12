<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkProviderCircuitStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `data` dos webhooks `provider.circuit_opened` (o provedor caiu no ambiente) e
 * `provider.circuit_closed` (voltou). Com o disjuntor aberto, as notas do provedor esperam e a
 * API volta a enviar sozinha quando ele fecha.
 */
final class FiscalNfseSdkWebhookProviderCircuitDataDto extends FiscalNfseSdkDto
{
    /** Valor de FiscalNfseSdkNfseProviderEnum. Use `providerEnum()`. */
    public ?string $provider = null;

    /** Valor de FiscalNfseSdkTpAmbEnum. Use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Valor de FiscalNfseSdkProviderCircuitStatusEnum. Use `circuitStatusEnum()`. */
    public ?string $circuit_status = null;

    /** Quando o disjuntor abriu, UTC `AAAA-MM-DDThh:mm:ssZ`. Só em `provider.circuit_opened`. */
    public ?string $opened_at = null;

    /** Classificação da última resposta do provedor (ex.: `NO_RESPONSE`). */
    public ?string $last_result_status = null;

    /** Status HTTP da última resposta do provedor, quando houve resposta. */
    public ?int $last_http_status = null;

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function circuitStatusEnum(): ?FiscalNfseSdkProviderCircuitStatusEnum
    {
        return $this->circuit_status === null ? null : FiscalNfseSdkProviderCircuitStatusEnum::tryFrom($this->circuit_status);
    }
}
