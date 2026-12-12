<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseEventList\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseEventList\Dtos\FiscalNfseSdkNfseEventListResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/events — 200 com os eventos da nota.
 */
final class FiscalNfseSdkNfseEventListGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/events';

    public function execute(string $nfsePublicId): FiscalNfseSdkNfseEventListResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $nfsePublicId))->get();

        return $this->toResult(FiscalNfseSdkNfseEventListResultDto::class, $response, static fn (mixed $data): array => ['items' => is_array($data) ? $data : []]);
    }
}
