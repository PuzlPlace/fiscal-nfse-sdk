<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Caminhos relativos dos recursos da nota.
 *
 * Espelho de `NfseLinksViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseLinksViewDto extends FiscalNfseSdkDto
{
    public ?string $self = null;

    public ?string $xml = null;

    public ?string $danfse = null;

    public ?string $events = null;

    public ?string $timeline = null;
}
