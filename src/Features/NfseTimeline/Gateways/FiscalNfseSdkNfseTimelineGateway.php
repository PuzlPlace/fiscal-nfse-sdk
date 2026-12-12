<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseTimeline\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos\FiscalNfseSdkNfseTimelineResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/timeline — 200 com a linha do tempo da nota.
 */
final class FiscalNfseSdkNfseTimelineGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/timeline';

    public function execute(string $publicId): FiscalNfseSdkNfseTimelineResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->get();

        return $this->toResult(FiscalNfseSdkNfseTimelineResultDto::class, $response, static fn (mixed $data): array => ['items' => is_array($data) ? $data : []]);
    }
}
