<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerUpsert\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/configuration/issuers — 201 com o emitente.
 *
 * Interno: quem chama é o `FiscalNfseSdkIssuerUpsertService`, que decide entre criar e atualizar
 * e monta o corpo.
 *
 * @internal
 */
final class FiscalNfseSdkIssuerCreateGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers';

    /**
     * @param  array<string, mixed>  $body
     */
    public function execute(array $body): FiscalNfseSdkIssuerResultDto
    {
        $response = $this->request(self::ENDPOINT)->addBody($body)->post();

        return $this->toResult(FiscalNfseSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
