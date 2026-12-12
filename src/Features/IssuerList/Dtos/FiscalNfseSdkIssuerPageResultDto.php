<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkPageResultDto;

/**
 * Página de `issuerList()`.
 */
final class FiscalNfseSdkIssuerPageResultDto extends FiscalNfseSdkPageResultDto
{
    /** @var array<int, FiscalNfseSdkIssuerListItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkIssuerListItemViewDto::class)]
    public array $items = [];
}
