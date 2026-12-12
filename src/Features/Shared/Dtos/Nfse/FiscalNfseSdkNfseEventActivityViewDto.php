<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_event_activities` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfseEventActivityViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseEventActivityViewDto extends FiscalNfseSdkDto
{
    public ?string $x_nome = null;

    public ?string $dt_ini = null;

    public ?string $dt_fim = null;

    public ?string $c_mun = null;

    public ?string $id_atv_evt = null;

    public ?string $cep = null;

    public ?string $c_end_post = null;

    public ?string $x_cidade = null;

    public ?string $x_est_prov_reg = null;

    public ?string $x_lgr = null;

    public ?string $nro = null;

    public ?string $x_cpl = null;

    public ?string $x_bairro = null;
}
