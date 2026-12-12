<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Issuer\FiscalNfseSdkIssuerViewDto;

/**
 * Resultado de `issuerUpsert()` e `issuerFind()`.
 */
final class FiscalNfseSdkIssuerResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkIssuerViewDto $issuer = null;

    /** O `issuerUpsert()` criou o emitente (201), em vez de atualizar um existente (200). */
    public function wasCreated(): bool
    {
        return ! $this->has_error && $this->http_status === 201;
    }
}
