<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfsePreview\Gateways;

use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;

/**
 * POST /api/fiscal/nfses/preview — DANFSe de pré-visualização (PDF, "SEM VALOR FISCAL") da nota
 * que o `nfseCreate()` emitiria, com o mesmo corpo. A DPS é montada e validada (regras e XSD), mas
 * nada é gravado na API nem enviado ao provedor. O `n_dps` mostrado é o próximo da série (ou o do
 * corpo). O emitente precisa de certificado A1 válido. 422 com os campos quando a nota é inválida.
 */
final class FiscalNfseSdkNfsePreviewGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfses/preview';

    public function execute(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkFileResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkFileResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT, 'application/pdf')->addBody($input->toPayload())->post();

        return $this->toFileResult($response, 'application/pdf', 'preview.pdf');
    }
}
