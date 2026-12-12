<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo de paginação das listagens que aceitam `paginate_type` (emitentes e tabelas de referência).
 *
 * Espelho de `PaginateTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkPaginateTypeEnum: int
{
    /** Paginacao por cursor */
    case CURSOR = 0;

    /** Paginacao simples (sem total) */
    case SIMPLE = 1;

    /** Paginacao completa (com total) */
    case NORMAL = 2;

    /** Sem paginacao */
    case NONE = 9;

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CURSOR => 'Paginacao por cursor',
            self::SIMPLE => 'Paginacao simples (sem total)',
            self::NORMAL => 'Paginacao completa (com total)',
            self::NONE => 'Sem paginacao',
        };
    }
}
