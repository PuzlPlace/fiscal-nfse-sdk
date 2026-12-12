<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\TaxReferenceList\Gateways;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTaxReferenceDatasetEnum;
use Puzl\FiscalNfseSdk\Features\Shared\Gateways\FiscalNfseSdkBaseGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferencePageResultDto;

/**
 * GET /api/tax-reference/{dataset}?date=&updated_since=&page=&per_page= — 200 com a página das
 * linhas da tabela.
 */
final class FiscalNfseSdkTaxReferenceListGateway extends FiscalNfseSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/%s';

    public function execute(FiscalNfseSdkTaxReferenceDatasetEnum|string $dataset, FiscalNfseSdkTaxReferenceListFilterDto $filter): FiscalNfseSdkTaxReferencePageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfseSdkTaxReferencePageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $dataset instanceof FiscalNfseSdkTaxReferenceDatasetEnum ? $dataset->value : $dataset))->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfseSdkTaxReferencePageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
