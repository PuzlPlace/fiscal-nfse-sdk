<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Entrada de `taxReferenceResolve()`: até 500 serviços resolvidos numa chamada só.
 */
final class FiscalNfseSdkTaxReferenceResolveDto extends FiscalNfseSdkInputDto
{
    /** @var array<int, FiscalNfseSdkTaxReferenceResolveItemDto> */
    #[PzDtoAttribute(FiscalNfseSdkTaxReferenceResolveItemDto::class), PzRequired, PzMin(1), PzMax(500)]
    public array $items = [];
}
