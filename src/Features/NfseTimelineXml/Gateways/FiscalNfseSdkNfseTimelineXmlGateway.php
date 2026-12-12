<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseTimelineXml\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/timeline/xml/{xml_log_id} — o XML de um passo da linha do
 * tempo, byte a byte. XML de outra nota responde 404.
 */
final class FiscalNfseSdkNfseTimelineXmlGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/timeline/xml/%s';

    public function execute(string $publicId, int $xmlLogId): FiscalNfseSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId, $xmlLogId), 'application/xml')->get();

        return $this->toFileResult($response, 'application/xml', $publicId.'-'.$xmlLogId.'.xml');
    }
}
