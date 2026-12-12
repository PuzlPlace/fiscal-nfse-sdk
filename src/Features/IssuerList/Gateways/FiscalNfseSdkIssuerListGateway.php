<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\IssuerList\Gateways;

use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerListFilterDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerPageResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/configuration/issuers — 200 com a página.
 */
final class FiscalNfseSdkIssuerListGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers';

    public function execute(FiscalNfseSdkIssuerListFilterDto $filter): FiscalNfseSdkIssuerPageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkIssuerPageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfseSdkIssuerPageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
