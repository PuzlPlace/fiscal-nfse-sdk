<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Entrada de `taxReferenceMunicipalAgreement()`: o convênio de um município com a Sefin Nacional
 * num ambiente.
 *
 * A consulta ao ADN usa o certificado de um emitente: o de `issuer_public_id` ou, sem ele, o
 * primeiro emitente com certificado válido.
 */
final class FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto extends FiscalNfseSdkInputDto
{
    /** Código IBGE do município, 7 dígitos. */
    #[PzRequired, PzMatches('/^\d{7}$/')]
    public ?string $c_mun = null;

    #[PzRequired]
    public ?FiscalNfseSdkTpAmbEnum $tp_amb = null;

    /** `public_id` do emitente cujo certificado faz a consulta. */
    #[PzLength(max: 40)]
    public ?string $issuer_public_id = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(string $cMun, FiscalNfseSdkTpAmbEnum $tpAmb, ?string $issuerPublicId = null): self
    {
        return self::from(['c_mun' => $cMun, 'tp_amb' => $tpAmb, 'issuer_public_id' => $issuerPublicId]);
    }
}
