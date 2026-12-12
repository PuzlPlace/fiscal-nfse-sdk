<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseEventXml\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * GET /api/fiscal/nfses/{public_id}/events/{event_public_id}/xml — o XML do evento registrado ou,
 * sem ele, o pedido assinado (enviado ou rejeitado). Evento ainda pendente → 409.
 */
final class FiscalNfseSdkNfseEventXmlGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/events/%s/xml';

    public function execute(string $nfsePublicId, string $eventPublicId): FiscalNfseSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $nfsePublicId, $eventPublicId), 'application/xml')->get();
        $filename = '';

        if (preg_match('/Id="(?:EVT|PRE)([0-9A-Z]{50})([0-9]{6})([0-9]{3})"/', $response->content, $match) === 1) {
            $filename = sprintf('%s-%s-%d.xml', $match[1], $match[2], (int) $match[3]);
        }

        return $this->toFileResult($response, 'application/xml', $filename);
    }
}
