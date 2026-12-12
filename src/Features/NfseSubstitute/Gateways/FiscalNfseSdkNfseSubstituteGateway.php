<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseSubstitute\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos\FiscalNfseSdkNfseSubstituteDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses/{public_id}/substitute — emite a substituta da nota `{public_id}`, com a
 * mesma idempotência da emissão (pela `reference` da substituta). 201 ou 200 com a NOVA nota.
 * Original fora de `AUTHORIZED`, de outro emitente/ambiente ou provedor sem substituição → 409/422.
 */
final class FiscalNfseSdkNfseSubstituteGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/substitute';

    public function execute(string $publicId, FiscalNfseSdkNfseSubstituteDto $input): FiscalNfseSdkNfseResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkNfseResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfseSdkNfseResultDto::class, $response, static fn (mixed $data): array => ['nfse' => $data]);
    }
}
