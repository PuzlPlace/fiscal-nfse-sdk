<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerOpSimpNacEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegApTribSnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegEspTribEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Emitente (prestador da DPS): identificação, regime, provedor, séries e metadados dos
 * certificados (o ativo primeiro). PFX e senha nunca saem da API.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkIssuerViewDto extends FiscalNfseSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    /** @var array<int, FiscalNfseSdkIssuerSeriesViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkIssuerSeriesViewDto::class)]
    public array $issuer_series = [];

    /** @var array<int, FiscalNfseSdkIssuerCertificateViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkIssuerCertificateViewDto::class)]
    public array $issuer_certificates = [];

    /**
     * Avisos do provedor (texto pronto para o usuario), sem bloquear o cadastro. Hoje: emitente
     * nao optante no Nacional em municipio que o cache do convenio diz nao aderente. Vazio sem aviso.
     */
    public array $provider_warnings = [];

    /** Prestador ativo. */
    public ?bool $is_active = null;

    /** Identificador do prestador no seu ERP (livre; único). */
    public ?string $external_id = null;

    /**
     * [prest/CNPJ | prest/CPF] Documento do prestador. 14 posições = CNPJ (alfanumérico só na
     * homologação: [0-9A-Z]{12}[0-9]{2}); 11 dígitos = CPF. A aplicação decide a tag pelo tamanho ao
     * montar o XML.
     */
    public ?string $cnpj_cpf = null;

    /** [prest/CAEPF] Cadastro de Atividade Econômica da Pessoa Física (14 dígitos). Só com CPF. */
    public ?string $caepf = null;

    /** [prest/IM] Inscrição municipal do prestador (1-15). */
    public ?string $im = null;

    /** [prest/xNome] Razão social ou nome (1-300). */
    public ?string $x_nome = null;

    /** [prest/end/xLgr] Logradouro (1-255). */
    public ?string $x_lgr = null;

    /** [prest/end/nro] Número (1-60, aceita S/N). */
    public ?string $nro = null;

    /** [prest/end/xCpl] Complemento (1-156). */
    public ?string $x_cpl = null;

    /** [prest/end/xBairro] Bairro (1-60). */
    public ?string $x_bairro = null;

    /**
     * [prest/end/endNac/cMun] Município do prestador (IBGE, 7 dígitos). Também define a UF/fuso de
     * cLocEmi.
     */
    public ?string $c_mun = null;

    /** [prest/end/endNac/CEP] CEP, 8 dígitos sem máscara. */
    public ?string $cep = null;

    /** [prest/fone] Telefone, só dígitos (6-20). */
    public ?string $fone = null;

    /** [prest/email] E-mail (1-80). */
    public ?string $email = null;

    /**
     * [prest/regTrib/opSimpNac] 1=Não optante; 2=MEI; 3=ME/EPP. Deve bater com o cadastro do Simples
     * na competência (E0160).
     *
     * Valor de FiscalNfseSdkIssuerOpSimpNacEnum; use `opSimpNacEnum()`.
     */
    public ?string $op_simp_nac = null;

    /**
     * [prest/regTrib/regApTribSN] Só ME/EPP (op_simp_nac=3, E0162): 1=Federais+ISSQN no SN; 2=Federais
     * no SN e ISSQN fora; 3=Ambos fora. Obrigatório com op_simp_nac=3 e proibido nos demais.
     *
     * Valor de FiscalNfseSdkIssuerRegApTribSnEnum; use `regApTribSnEnum()`.
     */
    public ?string $reg_ap_trib_sn = null;

    /**
     * [prest/regTrib/regEspTrib] 0 Nenhum; 1 Cooperativa; 2 Estimativa; 3 ME municipal; 4
     * Notário/registrador; 5 Autônomo; 6 Sociedade de profissionais; 9 Outros.
     *
     * Valor de FiscalNfseSdkIssuerRegEspTribEnum; use `regEspTribEnum()`.
     */
    public ?string $reg_esp_trib = null;

    /**
     * Por onde as notas sao emitidas. Obrigatorio no create (Request). Nulo so no update = mantem o
     * atual.
     *
     * Valor de FiscalNfseSdkNfseProviderEnum; use `providerEnum()`.
     */
    public ?string $provider = null;

    public function opSimpNacEnum(): ?FiscalNfseSdkIssuerOpSimpNacEnum
    {
        return $this->op_simp_nac === null ? null : FiscalNfseSdkIssuerOpSimpNacEnum::tryFrom($this->op_simp_nac);
    }

    public function regApTribSnEnum(): ?FiscalNfseSdkIssuerRegApTribSnEnum
    {
        return $this->reg_ap_trib_sn === null ? null : FiscalNfseSdkIssuerRegApTribSnEnum::tryFrom($this->reg_ap_trib_sn);
    }

    public function regEspTribEnum(): ?FiscalNfseSdkIssuerRegEspTribEnum
    {
        return $this->reg_esp_trib === null ? null : FiscalNfseSdkIssuerRegEspTribEnum::tryFrom($this->reg_esp_trib);
    }

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }
}
