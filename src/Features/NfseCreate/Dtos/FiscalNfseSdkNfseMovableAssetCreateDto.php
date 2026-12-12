<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_movable_assets` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Bem movel (`bensMoveis`); `sequence` e da API.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseMovableAssetCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseMovableAssetCreateDto extends FiscalNfseSdkInputDto
{
    /** [bensMoveis/cNCMBemMovel] */
    #[PzRequired, PzLength(min: 8, max: 8)]
    public ?string $c_ncm_bem_movel = null;

    /** [bensMoveis/xNCMBemMovel] */
    #[PzRequired, PzLength(max: 150)]
    public ?string $x_ncm_bem_movel = null;

    /** [bensMoveis/qtdNCMBemMovel] 1..999. */
    #[PzRequired, PzMin(1), PzMax(999)]
    public ?int $qtd_ncm_bem_movel = null;
}
