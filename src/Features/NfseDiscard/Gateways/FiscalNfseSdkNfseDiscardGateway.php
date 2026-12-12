<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseDiscard\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses/{public_id}/discard — desiste de uma nota que o provedor nunca gerou
 * (`PENDING` ou `REJECTED`): ela vira `DISCARDED` e o número da DPS fica sem uso (a NFS-e não tem
 * inutilização). Já descartada → 200, sem efeito. Qualquer outro estado → 409.
 */
final class FiscalNfseSdkNfseDiscardGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/discard';

    public function execute(string $publicId): FiscalNfseSdkNfseResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfseSdkNfseResultDto::class, $response, static fn (mixed $data): array => ['nfse' => $data]);
    }
}
