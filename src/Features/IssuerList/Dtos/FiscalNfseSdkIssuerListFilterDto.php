<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkPaginateTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Filtro de `issuerList()`. Sem filtro, a API lista por razão social, 15 por página, com
 * paginação por cursor.
 */
final class FiscalNfseSdkIssuerListFilterDto extends FiscalNfseSdkInputDto
{
    /** Cursor (padrão), simples, completa (com total) ou sem paginação. */
    public ?FiscalNfseSdkPaginateTypeEnum $paginate_type = null;

    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Número da página, ou o cursor devolvido em `next_page`. */
    #[PzLength(max: 1000)]
    public ?string $page = null;

    /** @var array<int, FiscalNfseSdkIssuerOrderByDto> */
    #[PzDtoAttribute(FiscalNfseSdkIssuerOrderByDto::class), PzMax(5)]
    public array $order_by = [];

    public ?FiscalNfseSdkIssuerCustomSearchDto $custom_search = null;
}
