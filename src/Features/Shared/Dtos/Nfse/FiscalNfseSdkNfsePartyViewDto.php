<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCNaoNifEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfsePartyRoleEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_parties` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfsePartyViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfsePartyViewDto extends FiscalNfseSdkDto
{
    /**
     * Prest | toma | interm | dest (IBSCBS/dest ou infDPS/dest no NT 009).
     *
     * Valor de FiscalNfseSdkNfsePartyRoleEnum; use `roleEnum()`.
     */
    public ?string $role = null;

    /** [CNPJ] [0-9A-Z]{14} */
    public ?string $cnpj = null;

    /** [CPF] */
    public ?string $cpf = null;

    /** [NIF] Identificação fiscal estrangeira. */
    public ?string $nif = null;

    /**
     * [cNaoNIF] 0=Não informado na origem; 1=Dispensado; 2=Não exigido.
     *
     * Valor de FiscalNfseSdkNfseCNaoNifEnum; use `cNaoNifEnum()`.
     */
    public ?string $c_nao_nif = null;

    /** [CAEPF] (não existe em dest). */
    public ?string $caepf = null;

    /** [IM] Inscrição municipal (não existe em dest). */
    public ?string $im = null;

    /** [xNome] 300 em prest/toma/interm; 150 em dest e no NT 009. Opcional em prest quando tpEmit=1. */
    public ?string $x_nome = null;

    /** [end/endNac/cMun] IBGE. */
    public ?string $c_mun = null;

    /** [end/endNac/CEP] */
    public ?string $cep = null;

    /** [end/endExt/cPais] ISO2. */
    public ?string $c_pais = null;

    /** [end/endExt/cEndPost] */
    public ?string $c_end_post = null;

    /** [end/endExt/xCidade] */
    public ?string $x_cidade = null;

    /** [end/endExt/xEstProvReg] */
    public ?string $x_est_prov_reg = null;

    /** [end/xLgr] */
    public ?string $x_lgr = null;

    /** [end/nro] */
    public ?string $nro = null;

    /** [end/xCpl] */
    public ?string $x_cpl = null;

    /** [end/xBairro] */
    public ?string $x_bairro = null;

    /** [fone] Só dígitos, 6..20. */
    public ?string $fone = null;

    /** [email] */
    public ?string $email = null;

    public function roleEnum(): ?FiscalNfseSdkNfsePartyRoleEnum
    {
        return $this->role === null ? null : FiscalNfseSdkNfsePartyRoleEnum::tryFrom($this->role);
    }

    public function cNaoNifEnum(): ?FiscalNfseSdkNfseCNaoNifEnum
    {
        return $this->c_nao_nif === null ? null : FiscalNfseSdkNfseCNaoNifEnum::tryFrom($this->c_nao_nif);
    }
}
