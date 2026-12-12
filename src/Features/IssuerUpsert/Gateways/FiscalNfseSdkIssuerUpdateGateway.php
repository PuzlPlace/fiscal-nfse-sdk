<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerUpsert\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * PUT /api/configuration/issuers/{public_id} — 200 com o emitente. PUT completo: o corpo é
 * o cadastro inteiro, já mesclado com o atual pelo `FiscalNfseSdkIssuerUpsertService`.
 *
 * @internal
 */
final class FiscalNfseSdkIssuerUpdateGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    /**
     * @param  array<string, mixed>  $body
     */
    public function execute(string $publicId, array $body): FiscalNfseSdkIssuerResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($body)->put();

        return $this->toResult(FiscalNfseSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
