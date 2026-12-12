<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

/**
 * Resultado de uma listagem paginada. Cada listagem declara o próprio `items` tipado.
 *
 * As listagens de NFS-e e de webhooks paginam por cursor: `next_page` é o cursor da próxima
 * página (vazio na última) e vai de volta no `page` do filtro. Nelas, `current_page`,
 * `last_page` e `total_count` saem `0`. As de emitentes e de tabelas de referência também
 * aceitam paginação numerada (`paginate_type`), e aí esses campos vêm preenchidos.
 *
 * ```php
 * $filter = FiscalNfseSdkNfseListFilterDto::from(['status' => 'AUTHORIZED']);
 * do {
 *     $page = FiscalNfseSdk::nfseList($filter);
 *     foreach ($page->items as $nfse) { ... }
 *     $filter->page = $page->next_page;
 * } while ($page->hasNextPage());
 * ```
 */
abstract class FiscalNfseSdkPageResultDto extends FiscalNfseSdkResultDto
{
    public int $current_page = 0;

    public int $per_page = 0;

    /** Valor de `FiscalNfseSdkPaginateTypeEnum` (0 = cursor). */
    public int $paginate_type = 0;

    public bool $has_next_page = false;

    /** Cursor (ou número) da próxima página; vazio na última. */
    public string $next_page = '';

    public int $last_page = 0;

    public int $total_count = 0;

    public function hasNextPage(): bool
    {
        return ! $this->has_error && $this->has_next_page && $this->next_page !== '';
    }
}
