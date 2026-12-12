<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkPageResultDto;

/**
 * Página de `taxReferenceList()`. Cada tabela tem colunas próprias, então as linhas chegam como
 * arrays crus, com as chaves da API.
 */
final class FiscalNfseSdkTaxReferencePageResultDto extends FiscalNfseSdkPageResultDto
{
    /** @var array<int, array<string, mixed>> */
    public array $items = [];
}
