<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;

/**
 * Resultado de `taxReferenceVersions()`.
 */
final class FiscalNfseSdkTaxReferenceVersionsResultDto extends FiscalNfseSdkResultDto
{
    /** @var array<int, FiscalNfseSdkTaxReferenceDatasetViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkTaxReferenceDatasetViewDto::class)]
    public array $datasets = [];

    /**
     * As versões como mapa `code => version`, no mesmo formato do `versions` de `taxReferenceResolve()`.
     *
     * @return array<string, int>
     */
    public function versions(): array
    {
        $versions = [];
        foreach ($this->datasets as $dataset) {
            if ($dataset->code !== null && $dataset->version !== null) {
                $versions[$dataset->code] = $dataset->version;
            }
        }

        return $versions;
    }
}
