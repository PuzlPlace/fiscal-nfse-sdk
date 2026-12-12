<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Critério de ordenação da listagem de emitentes. Só as colunas de `COLUMNS` (nome
 * qualificado) são aceitas.
 */
final class FiscalNfseSdkIssuerOrderByDto extends FiscalNfseSdkInputDto
{
    public const COLUMNS = [
        'issuers.x_nome',
        'issuers.cnpj_cpf',
        'issuers.c_mun',
        'issuers.created_at',
        'issuers.updated_at',
    ];

    #[PzRequired, PzIn(self::COLUMNS)]
    public ?string $column = null;

    /** Ordem decrescente. */
    public ?bool $is_desc = null;

    public static function make(string $column, bool $isDesc = false): self
    {
        return self::from(['column' => $column, 'is_desc' => $isDesc]);
    }
}
