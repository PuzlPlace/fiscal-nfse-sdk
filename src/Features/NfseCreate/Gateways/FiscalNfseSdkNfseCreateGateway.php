<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses — emissão assíncrona, idempotente pela `reference`.
 *
 * 201: aceita (nota nova ou reenvio corrigido de uma rejeitada).
 * 200: a mesma `reference` com o mesmo corpo. A nota volta no estado atual, em processamento ou
 * com desfecho. Repetir a chamada depois de um timeout é seguro: nunca gera uma segunda nota.
 */
final class FiscalNfseSdkNfseCreateGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses';

    public function execute(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkNfseResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkNfseResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfseSdkNfseResultDto::class, $response, static fn (mixed $data): array => ['nfse' => $data]);
    }
}
