<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;

/**
 * Grupo `nfse_construction` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Obra (`obra`): um de `c_obra`, `c_cib` ou endereco.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseConstructionCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseConstructionCreateDto extends FiscalNfseSdkInputDto
{
    #[PzLength(max: 30)]
    public ?string $insc_imob_fisc = null;

    #[PzLength(max: 30)]
    public ?string $c_obra = null;

    #[PzLength(min: 8, max: 8)]
    public ?string $c_cib = null;

    #[PzLength(min: 8, max: 8), PzMatches('/^[0-9]{8}$/')]
    public ?string $cep = null;

    #[PzLength(max: 11)]
    public ?string $c_end_post = null;

    #[PzLength(max: 60)]
    public ?string $x_cidade = null;

    #[PzLength(max: 60)]
    public ?string $x_est_prov_reg = null;

    #[PzLength(max: 255)]
    public ?string $x_lgr = null;

    #[PzLength(max: 60)]
    public ?string $nro = null;

    #[PzLength(max: 156)]
    public ?string $x_cpl = null;

    #[PzLength(max: 60)]
    public ?string $x_bairro = null;
}
