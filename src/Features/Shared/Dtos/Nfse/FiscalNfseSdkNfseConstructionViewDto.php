<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_constructions` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseConstructionViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseConstructionViewDto extends FiscalNfseSdkDto
{
    public ?string $insc_imob_fisc = null;

    public ?string $c_obra = null;

    public ?string $c_cib = null;

    public ?string $cep = null;

    public ?string $c_end_post = null;

    public ?string $x_cidade = null;

    public ?string $x_est_prov_reg = null;

    public ?string $x_lgr = null;

    public ?string $nro = null;

    public ?string $x_cpl = null;

    public ?string $x_bairro = null;
}
