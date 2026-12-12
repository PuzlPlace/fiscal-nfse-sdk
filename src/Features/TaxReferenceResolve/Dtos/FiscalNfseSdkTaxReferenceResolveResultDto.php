<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Resultado de `taxReferenceResolve()`.
 */
final class FiscalNfseSdkTaxReferenceResolveResultDto extends FiscalNfseSdkResultDto
{
    /**
     * Versão de cada tabela usada na resolução (`ibs-cbs-rates` => 3, ...), para gravar junto do
     * cálculo.
     *
     * @var array<string, int>
     */
    public array $versions = [];

    /** @var array<int, FiscalNfseSdkTaxReferenceResolveItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkTaxReferenceResolveItemViewDto::class)]
    public array $items = [];
}
