<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseDanfse\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/danfse — o DANFSe em PDF, gerado na hora a partir do XML da
 * NFS-e (sem chamar o provedor). Cancelada ou substituída sai com a marca. Nota sem NFS-e gerada
 * (rejeitada, em processamento) → 409.
 */
final class FiscalNfseSdkNfseDanfseGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/danfse';

    public function execute(string $publicId): FiscalNfseSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId), 'application/pdf')->get();

        return $this->toFileResult($response, 'application/pdf');
    }
}
