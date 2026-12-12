<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Bloco `attention` (derivado): o alerta `nfse.attention_required` em aberto — sai do ultimo
 * alerta publicado para a nota, e so enquanto ela continua no estado em que estava quando o alerta
 * saiu. `reason` e o valor do `NfseAttentionReasonEnum` gravado no envelope (texto, para a leitura
 * nao depender do enum); `occurred_at` em UTC.
 *
 * Espelho de `NfseAttentionViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseAttentionViewDto extends FiscalNfseSdkDto
{
    public ?string $reason = null;

    public ?string $message = null;

    public ?string $occurred_at = null;
}
