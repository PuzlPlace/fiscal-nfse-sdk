<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\NfseEvent\FiscalNfseSdkNfseEventListItemViewDto;

/**
 * Resultado de `nfseCancel()`: o EVENTO de cancelamento (101101), não a nota.
 *
 * 202 = pedido aceito ou ainda em andamento (`PENDING`/`SENT`): o desfecho chega pelo webhook
 * `nfse.canceled` ou `nfse.cancellation_rejected`. 200 = desfecho já conhecido (`REGISTERED`,
 * ou `REJECTED` com o mesmo motivo). Repetir o pedido nunca duplica o evento.
 */
final class FiscalNfseSdkNfseEventResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkNfseEventListItemViewDto $event = null;
}
