<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseFind\Gateways;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}?include=... — 200 com a nota.
 */
final class FiscalNfseSdkNfseFindGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s';

    public function execute(string $publicId, FiscalNfseSdkNfseIncludeEnum ...$include): FiscalNfseSdkNfseResultDto
    {
        $request = $this->request($this->path(self::ENDPOINT, $publicId));

        if ($include !== []) {
            $values = array_unique(array_map(static fn (FiscalNfseSdkNfseIncludeEnum $item): string => $item->value, $include));
            $request->addQuery('include', implode(',', $values));
        }

        return $this->toResult(FiscalNfseSdkNfseResultDto::class, $request->get(), static fn (mixed $data): array => ['nfse' => $data]);
    }
}
