<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Parametrização municipal do serviço (`c_trib_nac`) na competência: convênio, alíquota do ISS e
 * benefícios. `available = false` = sem cache e sem resposta da Sefin (`agreement = unknown`).
 *
 * Espelho de `MunicipalParameterViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceMunicipalParameterViewDto extends FiscalNfseSdkDto
{
    public ?string $c_mun = null;

    public ?string $c_trib_nac = null;

    public ?string $competence = null;

    /** `active` | `inactive` | `unknown` */
    public ?string $agreement = null;

    public ?float $rate = null;

    public ?bool $administered = null;

    /** @var array<int|string, mixed> */
    public array $benefits = [];

    public ?string $fetched_at = null;

    public ?bool $stale = null;

    public ?bool $available = null;
}
