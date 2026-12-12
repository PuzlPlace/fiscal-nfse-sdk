<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseAdviceEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Bloco `provider_result` (derivado, so leitura): o ultimo retorno do provedor com codigo no
 * diario (`xml_logs.code`/`message` da DPS), o `advice` da ultima rejeicao e a identificacao da
 * NFS-e gerada (chave, numero, `dhProc` em UTC `Y-m-d\TH:i:s\Z`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseProviderResultViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseProviderResultViewDto extends FiscalNfseSdkDto
{
    public ?string $code = null;

    public ?string $message = null;

    /** Valor de FiscalNfseSdkNfseAdviceEnum; use `adviceEnum()`. */
    public ?string $advice = null;

    public ?string $ch_nfse = null;

    public ?int $n_nfse = null;

    public ?string $dh_proc = null;

    public ?string $provider_reference = null;

    public ?string $provider_protocol = null;

    public ?string $provider_verification_code = null;

    public function adviceEnum(): ?FiscalNfseSdkNfseAdviceEnum
    {
        return $this->advice === null ? null : FiscalNfseSdkNfseAdviceEnum::tryFrom($this->advice);
    }
}
