<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_movable_assets` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseMovableAssetViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseMovableAssetViewDto extends FiscalNfseSdkDto
{
    /** 1..1000 */
    public ?int $sequence = null;

    /** [bensMoveis/cNCMBemMovel] */
    public ?string $c_ncm_bem_movel = null;

    /** [bensMoveis/xNCMBemMovel] */
    public ?string $x_ncm_bem_movel = null;

    /** [bensMoveis/qtdNCMBemMovel] 1..999. */
    public ?int $qtd_ncm_bem_movel = null;
}
