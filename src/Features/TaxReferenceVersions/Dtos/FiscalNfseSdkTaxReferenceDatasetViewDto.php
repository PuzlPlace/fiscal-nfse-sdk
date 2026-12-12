<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Versão atual de uma tabela de referência. Guarde a versão e só baixe a tabela de novo quando ela
 * mudar.
 *
 * Espelho de `DatasetVersionDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceDatasetViewDto extends FiscalNfseSdkDto
{
    public ?string $code = null;

    public ?int $version = null;

    public ?string $changed_at = null;
}
