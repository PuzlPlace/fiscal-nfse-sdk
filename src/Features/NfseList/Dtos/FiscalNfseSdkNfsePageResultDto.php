<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseList\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkPageResultDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Página de `nfseList()`.
 */
final class FiscalNfseSdkNfsePageResultDto extends FiscalNfseSdkPageResultDto
{
    /** @var array<int, FiscalNfseSdkNfseListItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseListItemViewDto::class)]
    public array $items = [];
}
