<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCNaoNifEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfsePartyRoleEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsEmail;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_parties` do payload de emissao (chaves = colunas da tabela, sem ids/FKs).
 * Tomador, intermediario ou destinatario (o prestador e o snapshot do emitente, gravado pela API).
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfsePartyCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfsePartyCreateDto extends FiscalNfseSdkInputDto
{
    /** Prest | toma | interm | dest (IBSCBS/dest ou infDPS/dest no NT 009). */
    #[PzRequired]
    public ?FiscalNfseSdkNfsePartyRoleEnum $role = null;

    /** [CNPJ] [0-9A-Z]{14} */
    #[PzLength(min: 14, max: 14), PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u')]
    public ?string $cnpj = null;

    /** [CPF] */
    #[PzLength(min: 11, max: 11), PzMatches('/^[0-9]{11}$/')]
    public ?string $cpf = null;

    /** [NIF] Identificação fiscal estrangeira. */
    #[PzLength(max: 40)]
    public ?string $nif = null;

    /** [cNaoNIF] 0=Não informado na origem; 1=Dispensado; 2=Não exigido. */
    public ?FiscalNfseSdkNfseCNaoNifEnum $c_nao_nif = null;

    /** [CAEPF] (não existe em dest). */
    #[PzLength(min: 14, max: 14)]
    public ?string $caepf = null;

    /** [IM] Inscrição municipal (não existe em dest). */
    #[PzLength(max: 15)]
    public ?string $im = null;

    /** [xNome] 300 em prest/toma/interm; 150 em dest e no NT 009. Opcional em prest quando tpEmit=1. */
    #[PzLength(max: 300)]
    public ?string $x_nome = null;

    /** [end/endNac/cMun] IBGE. */
    #[PzLength(min: 7, max: 7), PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun = null;

    /** [end/endNac/CEP] */
    #[PzLength(min: 8, max: 8), PzMatches('/^[0-9]{8}$/')]
    public ?string $cep = null;

    /** [end/endExt/cPais] ISO2. */
    #[PzLength(min: 2, max: 2)]
    public ?string $c_pais = null;

    /** [end/endExt/cEndPost] */
    #[PzLength(max: 11)]
    public ?string $c_end_post = null;

    /** [end/endExt/xCidade] */
    #[PzLength(max: 60)]
    public ?string $x_cidade = null;

    /** [end/endExt/xEstProvReg] */
    #[PzLength(max: 60)]
    public ?string $x_est_prov_reg = null;

    /** [end/xLgr] */
    #[PzLength(max: 255)]
    public ?string $x_lgr = null;

    /** [end/nro] */
    #[PzLength(max: 60)]
    public ?string $nro = null;

    /** [end/xCpl] */
    #[PzLength(max: 156)]
    public ?string $x_cpl = null;

    /** [end/xBairro] */
    #[PzLength(max: 60)]
    public ?string $x_bairro = null;

    /** [fone] Só dígitos, 6..20. */
    #[PzMatches('/^[0-9]{6,20}$/'), PzLength(max: 20)]
    public ?string $fone = null;

    /** [email] */
    #[PzIsEmail, PzLength(max: 80)]
    public ?string $email = null;
}
