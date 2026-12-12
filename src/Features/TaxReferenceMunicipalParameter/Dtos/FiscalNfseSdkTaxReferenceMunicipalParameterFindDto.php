<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Entrada de `taxReferenceMunicipalParameter()`: a parametrização do município para um serviço
 * (`c_trib_nac`) numa competência. Útil para conferir alíquota do ISS e benefícios antes de emitir.
 *
 * A consulta à Sefin usa o certificado de um emitente: o de `issuer_public_id` ou, sem ele, o
 * primeiro emitente com certificado válido.
 */
final class FiscalNfseSdkTaxReferenceMunicipalParameterFindDto extends FiscalNfseSdkInputDto
{
    /** Código IBGE do município, 7 dígitos. */
    #[PzRequired, PzMatches('/^\d{7}$/')]
    public ?string $c_mun = null;

    /** [cTribNac] Código de tributação nacional, 6 dígitos. */
    #[PzRequired, PzMatches('/^\d{6}$/')]
    public ?string $c_trib_nac = null;

    /** Competência, `AAAA-MM-DD` (a API usa o mês). */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $competence = null;

    /** `public_id` do emitente cujo certificado faz a consulta. */
    #[PzLength(max: 40)]
    public ?string $issuer_public_id = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(string $cMun, string $cTribNac, string $competence, ?string $issuerPublicId = null): self
    {
        return self::from(['c_mun' => $cMun, 'c_trib_nac' => $cTribNac, 'competence' => $competence, 'issuer_public_id' => $issuerPublicId]);
    }
}
