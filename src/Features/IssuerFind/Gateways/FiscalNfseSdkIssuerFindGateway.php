<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerFind\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/configuration/issuers/{public_id} — 200 com o emitente, as séries e os certificados.
 */
final class FiscalNfseSdkIssuerFindGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    public function execute(string $publicId): FiscalNfseSdkIssuerResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->get();

        return $this->toResult(FiscalNfseSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
