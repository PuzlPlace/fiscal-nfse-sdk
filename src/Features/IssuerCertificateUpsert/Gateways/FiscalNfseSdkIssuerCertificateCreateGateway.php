<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Gateways;

use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/configuration/issuers/{public_id}/certificates — 201 com os metadados.
 *
 * Interno: quem chama é o `FiscalNfseSdkIssuerCertificateUpsertService`.
 *
 * @internal
 */
final class FiscalNfseSdkIssuerCertificateCreateGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s/certificates';

    public function execute(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input): FiscalNfseSdkIssuerCertificateResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $issuerPublicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfseSdkIssuerCertificateResultDto::class, $response, static fn (mixed $data): array => ['certificate' => $data]);
    }
}
