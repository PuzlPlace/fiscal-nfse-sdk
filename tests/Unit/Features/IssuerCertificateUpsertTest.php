<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Services\FiscalNfseSdkIssuerCertificateUpsertService;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use Puzl\FiscalNfseSdk\Tests\Unit\Dtos\FiscalNfseSdkInputDtosTest;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

#[RequiresPhpExtension('openssl')]
final class IssuerCertificateUpsertTest extends FiscalNfseSdkTestCase
{
    private const PASSWORD = 'senha-de-teste';

    /** PFX autoassinado gerado na hora: o thumbprint vem do próprio certificado. */
    private static function pfx(): string
    {
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $csr = openssl_csr_new(['commonName' => 'EMITENTE TESTE:11222333000181'], $key);
        $certificate = openssl_csr_sign($csr, null, $key, 365);
        openssl_pkcs12_export($certificate, $pfx, $key, self::PASSWORD);

        return $pfx;
    }

    /**
     * @param  array<int, array<string, mixed>>  $certificates
     */
    private function respondIssuer(array $certificates): void
    {
        $this->recorder->respondData(200, [
            ...FiscalNfseSdkInputDtosTest::issuer(),
            'public_id' => self::ISSUER_ID,
            'issuer_series' => [],
            'issuer_certificates' => $certificates,
        ]);
    }

    public function test_thumbprint_matches_openssl_fingerprint(): void
    {
        $pfx = self::pfx();
        openssl_pkcs12_read($pfx, $parts, self::PASSWORD);

        self::assertSame(
            strtoupper((string) openssl_x509_fingerprint($parts['cert'], 'sha1')),
            FiscalNfseSdkIssuerCertificateUpsertService::thumbprint(base64_encode($pfx), self::PASSWORD),
        );
        self::assertNull(FiscalNfseSdkIssuerCertificateUpsertService::thumbprint(base64_encode($pfx), 'senha-errada'));
    }

    public function test_same_active_certificate_is_not_sent_again(): void
    {
        $pfx = self::pfx();
        $thumbprint = FiscalNfseSdkIssuerCertificateUpsertService::thumbprint(base64_encode($pfx), self::PASSWORD);
        $this->respondIssuer([
            ['id' => 3, 'status' => 'ACTIVE', 'thumbprint_sha1' => strtolower((string) $thumbprint)],
            ['id' => 2, 'status' => 'REPLACED', 'thumbprint_sha1' => str_repeat('A', 40)],
        ]);

        $result = $this->makeClient()->issuerCertificateUpsert(self::ISSUER_ID, FiscalNfseSdkIssuerCertificateUpsertDto::fromContent($pfx, self::PASSWORD));

        self::assertCount(1, $this->recorder->requests);
        $this->assertApiRequest($this->recorder->last(), 'GET', '/configuration/issuers/'.self::ISSUER_ID);
        self::assertTrue($result->isSuccess());
        self::assertFalse($result->wasCreated());
        self::assertSame(3, $result->certificate?->id);
    }

    public function test_new_certificate_is_sent(): void
    {
        $this->respondIssuer([['id' => 3, 'status' => 'ACTIVE', 'thumbprint_sha1' => str_repeat('B', 40)]]);
        $this->recorder->respondData(201, ['id' => 4, 'status' => 'ACTIVE']);

        $result = $this->makeClient()->issuerCertificateUpsert(self::ISSUER_ID, FiscalNfseSdkIssuerCertificateUpsertDto::fromContent(self::pfx(), self::PASSWORD));

        $post = $this->recorder->last();
        $this->assertApiRequest($post, 'POST', '/configuration/issuers/'.self::ISSUER_ID.'/certificates');
        self::assertSame(self::PASSWORD, $post->json()['password']);
        self::assertTrue($result->wasCreated());
        self::assertSame(4, $result->certificate?->id);
    }

    public function test_pfx_that_does_not_open_locally_is_left_to_the_api(): void
    {
        $this->recorder->respondError(422, 'FNS-3001', 'Nao foi possivel abrir o certificado.', ['pfx_base64' => ['Nao foi possivel abrir o certificado.']]);

        $result = $this->makeClient()->issuerCertificateUpsert(self::ISSUER_ID, FiscalNfseSdkIssuerCertificateUpsertDto::fromContent('nao-e-pfx', 'x'));

        self::assertCount(1, $this->recorder->requests);
        self::assertSame('POST', $this->recorder->last()->method);
        self::assertArrayHasKey('pfx_base64', $result->errors);
    }

    public function test_unknown_issuer_is_reported(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Emitente nao encontrado.');

        $result = $this->makeClient()->issuerCertificateUpsert(self::ISSUER_ID, FiscalNfseSdkIssuerCertificateUpsertDto::fromContent(self::pfx(), self::PASSWORD));

        self::assertTrue($result->isNotFound());
        self::assertCount(1, $this->recorder->requests);
    }
}
