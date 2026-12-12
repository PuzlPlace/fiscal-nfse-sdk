<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerOpSimpNacEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegApTribSnEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerRegEspTribEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkCnpjCpf;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkProhibitedUnless;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIsEmail;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\PzDto\Attributes\Validation\PzRequiredIf;

/**
 * Emitente (prestador da DPS) — entrada de `issuerUpsert()`: cria se o CNPJ/CPF ainda não está
 * cadastrado, atualiza se já está. Quem chama não precisa saber qual dos dois.
 *
 * Os campos com nome de tag (`x_nome`, `c_mun`, `cep`...) são o grupo `prest` da DPS: vão
 * literais para a nota, então seguem o formato do leiaute. Sem máscara, só dígitos onde o
 * leiaute pede. O certificado digital é enviado depois, por `issuerCertificateUpsert()`.
 *
 * Na atualização, só o que foi informado muda:
 *
 * - campo `null` mantém o valor atual. Para APAGAR um campo opcional, informe-o como `null`
 *   no `from()` (`['im' => null]`): o DTO sabe que ele veio;
 * - séries são casadas por `tp_amb` + `serie` (ver `FiscalNfseSdkIssuerSeriesDto`).
 *
 * `cnpj_cpf` é a identidade do emitente: não dá para mudá-lo por aqui (um CNPJ novo é outro
 * emitente). `external_id` também é único no serviço.
 */
final class FiscalNfseSdkIssuerUpsertDto extends FiscalNfseSdkInputDto
{
    /** Identificador do emitente no seu sistema (opcional, único). */
    #[PzLength(max: 64)]
    public ?string $external_id = null;

    /** [CNPJ | CPF] CNPJ (inclusive alfanumérico) ou CPF, sem máscara, com o dígito verificador conferido. */
    #[PzRequired, FiscalNfseSdkCnpjCpf]
    public ?string $cnpj_cpf = null;

    /** [CAEPF] Cadastro de Atividade Econômica da Pessoa Física, 14 dígitos. */
    #[PzMatches('/^[0-9]{14}$/')]
    public ?string $caepf = null;

    /** [IM] Inscrição municipal. */
    #[PzLength(max: 15)]
    public ?string $im = null;

    /** [xNome] Razão social ou nome. */
    #[PzRequired, PzLength(max: 300)]
    public ?string $x_nome = null;

    /** [xLgr] Logradouro. */
    #[PzRequired, PzLength(max: 255)]
    public ?string $x_lgr = null;

    /** [nro] Número. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $nro = null;

    /** [xCpl] Complemento. */
    #[PzLength(max: 156)]
    public ?string $x_cpl = null;

    /** [xBairro] Bairro. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $x_bairro = null;

    /** [cMun] Código IBGE do município, 7 dígitos. É ele que decide o convênio e o local de emissão. */
    #[PzRequired, PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun = null;

    /** [CEP] 8 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{8}$/')]
    public ?string $cep = null;

    /** [fone] Telefone, 6 a 20 dígitos. */
    #[PzMatches('/^[0-9]{6,20}$/')]
    public ?string $fone = null;

    /** [email] E-mail do prestador. */
    #[PzIsEmail, PzLength(max: 80)]
    public ?string $email = null;

    /** [opSimpNac] Situação perante o Simples Nacional. */
    #[PzRequired]
    public ?FiscalNfseSdkIssuerOpSimpNacEnum $op_simp_nac = null;

    /** [regApTribSN] Regime de apuração do Simples: obrigatório para ME/EPP (`op_simp_nac = 3`) e proibido nos demais. */
    #[PzRequiredIf('op_simp_nac', '3'), FiscalNfseSdkProhibitedUnless('op_simp_nac', '3')]
    public ?FiscalNfseSdkIssuerRegApTribSnEnum $reg_ap_trib_sn = null;

    /** [regEspTrib] Regime especial de tributação municipal. */
    #[PzRequired]
    public ?FiscalNfseSdkIssuerRegEspTribEnum $reg_esp_trib = null;

    /**
     * Por onde as notas do emitente são emitidas: o Ambiente Nacional ou um provedor municipal.
     * Obrigatório na criação. Na atualização, `null` mantém o atual.
     */
    public ?FiscalNfseSdkNfseProviderEnum $provider = null;

    /**
     * Situação. Na criação, todo emitente nasce ativo. `false` desativa (o caminho para tirar
     * de uso um emitente com notas). `null` mantém a atual.
     */
    public ?bool $is_active = null;

    /**
     * Séries da DPS por ambiente. A emissão num ambiente só funciona com uma série ativa nele.
     *
     * @var array<int, FiscalNfseSdkIssuerSeriesDto>
     */
    #[PzDtoAttribute(FiscalNfseSdkIssuerSeriesDto::class)]
    public array $issuer_series = [];

}
