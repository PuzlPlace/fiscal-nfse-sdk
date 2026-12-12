<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkUfEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Um serviço a resolver em `taxReferenceResolve()`. `uf_dest`/`c_mun_dest` são o local da
 * incidência do IBS/CBS.
 */
final class FiscalNfseSdkTaxReferenceResolveItemDto extends FiscalNfseSdkInputDto
{
    /** Chave livre do chamador. Volta igual no item da resposta. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $key = null;

    /** Data de referência (vigência), `AAAA-MM-DD`. */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $date = null;

    /** UF da incidência do IBS/CBS. `EX` = exterior. */
    #[PzRequired]
    public ?FiscalNfseSdkUfEnum $uf_dest = null;

    /** Código IBGE do município da incidência (alíquota municipal do IBS). */
    #[PzMatches('/^\d{7}$/')]
    public ?string $c_mun_dest = null;

    /** [cClassTrib] Classificação tributária do IBS/CBS, 6 dígitos. */
    #[PzMatches('/^\d{6}$/')]
    public ?string $c_class_trib = null;

    /** [cTribNac] Código de tributação nacional (Lista Nacional de Serviços), 6 dígitos. */
    #[PzMatches('/^\d{6}$/')]
    public ?string $c_trib_nac = null;

    /** [cNBS] Nomenclatura Brasileira de Serviços, 9 dígitos. */
    #[PzMatches('/^\d{9}$/')]
    public ?string $nbs = null;
}
