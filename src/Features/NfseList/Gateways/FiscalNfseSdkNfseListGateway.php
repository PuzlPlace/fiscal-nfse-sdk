<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseList\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfseListFilterDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfsePageResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses — 200 com a página (cursor).
 */
final class FiscalNfseSdkNfseListGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses';

    public function execute(FiscalNfseSdkNfseListFilterDto $filter): FiscalNfseSdkNfsePageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkNfsePageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfseSdkNfsePageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
