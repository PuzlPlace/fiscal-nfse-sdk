<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseSync\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses/{public_id}/sync — 202 com a nota como está. A API retoma o passo da
 * situação dela: emissão (`PENDING`, `SIGNED`), consulta (`SENT`, `IN_QUERY`) ou leitura dos eventos
 * no Ambiente Nacional (`AUTHORIZED`, `BLOCKED`). Notas finais não disparam nada.
 *
 * Não chame em laço: cada sync pode virar consulta ao provedor, e o provedor bloqueia o emitente
 * por excesso de chamadas (429, webhook `provider.issuer_blocked`).
 */
final class FiscalNfseSdkNfseSyncGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/%s/sync';

    public function execute(string $publicId): FiscalNfseSdkNfseResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfseSdkNfseResultDto::class, $response, static fn (mixed $data): array => ['nfse' => $data]);
    }
}
