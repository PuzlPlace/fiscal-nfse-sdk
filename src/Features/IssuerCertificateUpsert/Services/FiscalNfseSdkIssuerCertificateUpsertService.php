<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Services;

use Closure;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkIssuerCertificateStatusEnum;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Gateways\FiscalNfseSdkIssuerCertificateCreateGateway;
use Puzl\FiscalNfseSdk\Features\IssuerFind\Gateways\FiscalNfseSdkIssuerFindGateway;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Garante que o certificado informado é o ATIVO do emitente.
 *
 * A API recusa reenviar um PFX já cadastrado (422, "já foi cadastrado"), o que torna o envio
 * não idempotente: um job que roda de novo, ou uma tela de configuração salva duas vezes,
 * falharia. Aqui o SDK abre o PFX localmente, calcula o thumbprint SHA-1 e compara com o
 * certificado ativo do emitente:
 *
 * - é o mesmo: devolve o ativo (200), sem enviar nada;
 * - é outro: envia (201); a API o coloca em uso e marca o anterior como `REPLACED`.
 *
 * Sem a extensão openssl, ou com um PFX que o OpenSSL local não abre (algoritmos antigos que
 * o servidor talvez aceite), o SDK envia direto e a API decide.
 */
final class FiscalNfseSdkIssuerCertificateUpsertService
{
    /**
     * @param  Closure(): PzRequestInterface  $requestFactory
     */
    public function __construct(
        private readonly FiscalNfseSdkConfig $config,
        private readonly Closure $requestFactory,
    ) {
    }

    public function execute(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input): FiscalNfseSdkIssuerCertificateResultDto
    {
        $errors = $input->validationErrors();
        if ($errors !== []) {
            return FiscalNfseSdkIssuerCertificateResultDto::validationFailure($errors);
        }

        $thumbprint = self::thumbprint((string) $input->pfx_base64, (string) $input->password);

        if ($thumbprint !== null) {
            $issuer = (new FiscalNfseSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($issuerPublicId);

            if ($issuer->has_error) {
                return FiscalNfseSdkIssuerCertificateResultDto::failureOf($issuer);
            }

            foreach ($issuer->issuer->issuer_certificates ?? [] as $certificate) {
                if ($certificate->statusEnum() === FiscalNfseSdkIssuerCertificateStatusEnum::ACTIVE
                    && strcasecmp((string) $certificate->thumbprint_sha1, $thumbprint) === 0) {
                    return FiscalNfseSdkIssuerCertificateResultDto::from([
                        'http_status' => 200,
                        'certificate' => $certificate->toArray(),
                    ]);
                }
            }
        }

        return (new FiscalNfseSdkIssuerCertificateCreateGateway($this->config, $this->requestFactory))->execute($issuerPublicId, $input);
    }

    /**
     * SHA-1 do certificado (DER) dentro do PFX — o mesmo thumbprint que a API guarda — ou
     * `null` quando não dá para abrir o PFX aqui.
     */
    public static function thumbprint(string $pfxBase64, #[\SensitiveParameter] string $password): ?string
    {
        if (! function_exists('openssl_pkcs12_read')) {
            return null;
        }

        $pfx = base64_decode($pfxBase64, true);
        $certificates = [];

        if ($pfx === false || ! @openssl_pkcs12_read($pfx, $certificates, $password) || ! isset($certificates['cert'])) {
            return null;
        }

        $fingerprint = @openssl_x509_fingerprint($certificates['cert'], 'sha1');

        return is_string($fingerprint) ? strtoupper($fingerprint) : null;
    }
}
