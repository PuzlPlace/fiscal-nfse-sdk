<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\NfseEvent;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Rotas do evento: `xml` (só registrado); `null` enquanto o documento não existe.
 *
 * Espelho de `NfseEventLinksDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseEventLinksViewDto extends FiscalNfseSdkDto
{
    /** XML do evento registrado (so REGISTERED). */
    public ?string $xml = null;

    public ?string $pdf = null;
}
