<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Outra NFS-e ligada a esta (substituta ou substituida), so pelos identificadores publicos.
 *
 * Espelho de `NfseReferenceViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseReferenceViewDto extends FiscalNfseSdkDto
{
    public ?string $public_id = null;

    public ?int $n_nfse = null;

    public ?string $ch_nfse = null;
}
