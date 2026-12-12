<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerOpSimpNacEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Item da listagem de emitentes, sem endereço completo. O objeto completo vem de `issuerFind()`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkIssuerListItemViewDto extends FiscalNfseSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** Identificador do prestador no seu ERP (livre; único). */
    public ?string $external_id = null;

    /**
     * [prest/CNPJ | prest/CPF] Documento do prestador. 14 posições = CNPJ (alfanumérico só na
     * homologação: [0-9A-Z]{12}[0-9]{2}); 11 dígitos = CPF. A aplicação decide a tag pelo tamanho ao
     * montar o XML.
     */
    public ?string $cnpj_cpf = null;

    /** [prest/xNome] Razão social ou nome (1-300). */
    public ?string $x_nome = null;

    /** [prest/IM] Inscrição municipal do prestador (1-15). */
    public ?string $im = null;

    /**
     * [prest/regTrib/opSimpNac] 1=Não optante; 2=MEI; 3=ME/EPP. Deve bater com o cadastro do Simples
     * na competência (E0160).
     *
     * Valor de FiscalNfseSdkIssuerOpSimpNacEnum; use `opSimpNacEnum()`.
     */
    public ?string $op_simp_nac = null;

    /**
     * Por onde as notas deste emitente são emitidas (NfseProviderEnum: nacional). Cada nota guarda a
     * cópia em nfses.provider.
     *
     * Valor de FiscalNfseSdkNfseProviderEnum; use `providerEnum()`.
     */
    public ?string $provider = null;

    /**
     * [prest/end/endNac/cMun] Município do prestador (IBGE, 7 dígitos). Também define a UF/fuso de
     * cLocEmi.
     */
    public ?string $c_mun = null;

    /** Prestador ativo. */
    public ?bool $is_active = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function opSimpNacEnum(): ?FiscalNfseSdkIssuerOpSimpNacEnum
    {
        return $this->op_simp_nac === null ? null : FiscalNfseSdkIssuerOpSimpNacEnum::tryFrom($this->op_simp_nac);
    }

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }
}
