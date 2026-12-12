<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkPaginateTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;

/**
 * Filtro de `taxReferenceList()` — linhas de uma tabela de referência. Sem `paginate_type`, a
 * paginação é por número (`page` = 1, 2, 3...).
 */
final class FiscalNfseSdkTaxReferenceListFilterDto extends FiscalNfseSdkInputDto
{
    /** Só as linhas vigentes nesta data (`AAAA-MM-DD`). */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $date = null;

    /** Só as linhas alteradas a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ`. */
    #[PzMatches('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/')]
    public ?string $updated_since = null;

    /** Cursor, simples, completa (com total) ou sem paginação. */
    public ?FiscalNfseSdkPaginateTypeEnum $paginate_type = null;

    /** Linhas por página, 1 a 1000. */
    #[PzMin(1), PzMax(1000)]
    public ?int $per_page = null;

    /** Número da página, ou o cursor devolvido em `next_page`. */
    #[PzLength(max: 1000)]
    public ?string $page = null;
}
