<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerCertificateFind\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/configuration/issuers/{public_id}/certificates/{id} — 200 com os metadados.
 */
final class FiscalNfseSdkIssuerCertificateFindGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s/certificates/%s';

    public function execute(string $issuerPublicId, int $certificateId): FiscalNfseSdkIssuerCertificateResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $issuerPublicId, $certificateId))->get();

        return $this->toResult(FiscalNfseSdkIssuerCertificateResultDto::class, $response, static fn (mixed $data): array => ['certificate' => $data]);
    }
}
