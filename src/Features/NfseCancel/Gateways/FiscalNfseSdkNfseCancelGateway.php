<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCancel\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseEventResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses/{public_id}/cancel — 202 (aceito/em andamento) ou 200 (desfecho já
 * conhecido), com o evento de cancelamento.
 */
final class FiscalNfseSdkNfseCancelGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/cancel';

    public function execute(string $publicId, FiscalNfseSdkNfseCancelDto $input): FiscalNfseSdkNfseEventResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkNfseEventResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfseSdkNfseEventResultDto::class, $response, static fn (mixed $data): array => ['event' => $data]);
    }
}
