<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseEventList\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\NfseEvent\FiscalNfseSdkNfseEventListItemViewDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Eventos de uma NFS-e (`nfseEventList()`): os pedidos por esta API e os recebidos do Ambiente
 * Nacional (`origin`). Nota sem eventos devolve `items` vazio. Nota inexistente, 404.
 */
final class FiscalNfseSdkNfseEventListResultDto extends FiscalNfseSdkResultDto
{
    /** @var array<int, FiscalNfseSdkNfseEventListItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseEventListItemViewDto::class)]
    public array $items = [];
}
