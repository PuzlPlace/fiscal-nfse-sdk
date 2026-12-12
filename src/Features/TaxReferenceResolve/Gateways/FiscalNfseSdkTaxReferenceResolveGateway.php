<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Gateways;

use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveResultDto;

/**
 * POST /api/tax-reference/resolve — 200 com as alíquotas da lei para cada item pedido.
 */
final class FiscalNfseSdkTaxReferenceResolveGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/resolve';

    public function execute(FiscalNfseSdkTaxReferenceResolveDto $input): FiscalNfseSdkTaxReferenceResolveResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkTaxReferenceResolveResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfseSdkTaxReferenceResolveResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
