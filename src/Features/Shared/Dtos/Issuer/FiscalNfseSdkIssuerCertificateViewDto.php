<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerCertificateStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerCertificateTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Metadados de um certificado do emitente. PFX e senha nunca saem da API.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerCertificateViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkIssuerCertificateViewDto extends FiscalNfseSdkDto
{
    public ?int $id = null;

    /**
     * Tipo: A1 (arquivo PFX em cofre). A3 (token/HSM) não é suportado.
     *
     * Valor de FiscalNfseSdkIssuerCertificateTypeEnum; use `certificateTypeEnum()`.
     */
    public ?string $certificate_type = null;

    /** Subject (DN) do certificado. */
    public ?string $subject = null;

    /** Emissor (AC) do certificado. */
    public ?string $issuer = null;

    /**
     * Documento constante no certificado (e-CNPJ ou e-CPF); a base deve bater com o prestador (a Sefin
     * confere o titular do mTLS). 14 posições = CNPJ (alfanumérico: [0-9A-Z]{12}[0-9]{2}); 11 dígitos
     * = CPF. A aplicação decide a tag (CNPJ ou CPF) pelo tamanho ao montar o XML.
     */
    public ?string $cnpj_cpf = null;

    /** Número de série do certificado (hex). */
    public ?string $serial_number = null;

    /** Impressão digital SHA-1 (hex, 40) — identifica o certificado nos logs sem expor segredo. */
    public ?string $thumbprint_sha1 = null;

    /** Início de validade (UTC). */
    public ?string $valid_from = null;

    /** Fim de validade (UTC) — base do alerta de vencimento (30, 15, 7 e 1 dia antes). */
    public ?string $valid_until = null;

    /**
     * ACTIVE = em uso (no máximo 1 por emitente — uk_certificates_issuer_id_active; vale para os 2
     * ambientes); REPLACED = substituído por novo upload (mantido: assinou notas antigas). O
     * vencimento não muda o status: é lido de valid_until (webhooks
     * certificate.expiring/certificate.expired).
     *
     * Valor de FiscalNfseSdkIssuerCertificateStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function certificateTypeEnum(): ?FiscalNfseSdkIssuerCertificateTypeEnum
    {
        return $this->certificate_type === null ? null : FiscalNfseSdkIssuerCertificateTypeEnum::tryFrom($this->certificate_type);
    }

    public function statusEnum(): ?FiscalNfseSdkIssuerCertificateStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkIssuerCertificateStatusEnum::tryFrom($this->status);
    }
}
