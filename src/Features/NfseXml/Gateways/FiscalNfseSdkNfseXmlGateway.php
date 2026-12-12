<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseXml\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/xml — o XML guardado, byte a byte: a NFS-e gerada pelo provedor
 * (autorizada, cancelada, substituída, bloqueada) ou, sem NFS-e, a última DPS assinada (rejeitada,
 * em processamento). Nota `PENDING` ainda não assinada → 409.
 */
final class FiscalNfseSdkNfseXmlGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/xml';

    public function execute(string $publicId): FiscalNfseSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId), 'application/xml')->get();
        $name = preg_match('/Id="NFS([0-9A-Z]{50})"|Id="(DPS[0-9A-Z]{42})"/', $response->content, $match) === 1
            ? ($match[1] !== '' ? $match[1] : $match[2])
            : '';

        return $this->toFileResult($response, 'application/xml', $name !== '' ? $name.'.xml' : '');
    }
}
