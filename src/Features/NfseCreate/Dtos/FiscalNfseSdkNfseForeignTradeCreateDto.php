<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMdPrestacaoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMdicEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseMovTempBensEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseVincPrestEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_foreign_trade` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Comercio exterior (`comExt`).
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseForeignTradeCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseForeignTradeCreateDto extends FiscalNfseSdkInputDto
{
    #[PzRequired]
    public ?FiscalNfseSdkNfseMdPrestacaoEnum $md_prestacao = null;

    #[PzRequired]
    public ?FiscalNfseSdkNfseVincPrestEnum $vinc_prest = null;

    #[PzRequired, PzLength(min: 3, max: 3)]
    public ?string $tp_moeda = null;

    #[PzLength(max: 20)]
    public ?string $n_fatura = null;

    /** Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas. */
    #[FiscalNfseSdkDecimal(13, 2)]
    public int|float|string|null $v_fatura = null;

    #[PzRequired, PzLength(min: 2, max: 2)]
    public ?string $mec_af_comex_p = null;

    #[PzRequired, PzLength(min: 2, max: 2)]
    public ?string $mec_af_comex_t = null;

    #[PzRequired]
    public ?FiscalNfseSdkNfseMovTempBensEnum $mov_temp_bens = null;

    #[PzLength(max: 15)]
    public ?string $n_duimp = null;

    #[PzLength(max: 14)]
    public ?string $n_due = null;

    #[PzRequired]
    public ?FiscalNfseSdkNfseMdicEnum $mdic = null;

    #[PzLength(max: 20)]
    public ?string $n_cont_cambio = null;
}
