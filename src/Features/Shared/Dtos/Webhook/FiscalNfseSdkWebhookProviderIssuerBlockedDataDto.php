<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `data` do webhook `provider.issuer_blocked`: o provedor respondeu 429 (excesso de chamadas) e
 * o emitente fica sem chamadas a ele até `blocked_until`. Revise o que está chamando
 * `nfseSync()` em laço.
 */
final class FiscalNfseSdkWebhookProviderIssuerBlockedDataDto extends FiscalNfseSdkDto
{
    /** Valor de FiscalNfseSdkNfseProviderEnum. Use `providerEnum()`. */
    public ?string $provider = null;

    /** `public_id` do emitente. */
    public ?string $issuer_id = null;

    public ?string $cnpj_cpf = null;

    /** Valor de FiscalNfseSdkTpAmbEnum. Use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Sempre 429. */
    public ?int $http_status = null;

    /** Até quando as chamadas ficam suspensas, UTC `AAAA-MM-DDThh:mm:ssZ`. */
    public ?string $blocked_until = null;

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }
}
