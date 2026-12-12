<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Convênio do município com a Sefin Nacional. `found = false` = município sem convênio. `stale =
 * true` = cópia em cache devolvida porque o ADN falhou. `available = false` = sem cache e sem
 * resposta: não leia como "não aderente".
 *
 * Espelho de `MunicipalAgreementViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkTaxReferenceMunicipalAgreementViewDto extends FiscalNfseSdkDto
{
    public ?string $c_mun = null;

    /** `1` producao | `2` homologacao */
    public ?string $tp_amb = null;

    public ?bool $found = null;

    public ?int $tipo_convenio = null;

    public ?bool $aderente_ambiente_nacional = null;

    /** Decide a emissao do emitente nao-Simples: so `true` libera. */
    public ?bool $aderente_emissor_nacional = null;

    public ?int $situacao_emissao_padrao_contribuintes_rfb = null;

    public ?bool $aderente_man = null;

    public ?string $mensagem = null;

    public ?string $fetched_at = null;

    public ?bool $stale = null;

    public ?bool $available = null;
}
