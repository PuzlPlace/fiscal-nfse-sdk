<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerDelete\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * DELETE /api/configuration/issuers/{public_id} — 204. Só emitente sem documento fiscal;
 * com documento, 406 — desative pelo `issuerUpsert()` (`is_active = false`).
 */
final class FiscalNfseSdkIssuerDeleteGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    public function execute(string $publicId): FiscalNfseSdkResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->delete();

        return $this->toResult(FiscalNfseSdkResultDto::class, $response);
    }
}
