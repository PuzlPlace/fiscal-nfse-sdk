<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_event_activity` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Atividade de evento (`atvEvento`): `id_atv_evt` ou endereco.
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseEventActivityCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseEventActivityCreateDto extends FiscalNfseSdkInputDto
{
    #[PzRequired, PzLength(max: 255)]
    public ?string $x_nome = null;

    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $dt_ini = null;

    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $dt_fim = null;

    #[PzLength(min: 7, max: 7), PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun = null;

    #[PzLength(max: 30)]
    public ?string $id_atv_evt = null;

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
