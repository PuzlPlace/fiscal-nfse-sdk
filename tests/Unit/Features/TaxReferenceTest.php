<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTaxReferenceDatasetEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkUfEnum;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveItemDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use Puzl\PzDto\Exceptions\PzDtoValidationException;

final class TaxReferenceTest extends FiscalNfseSdkTestCase
{
    public function test_versions(): void
    {
        $this->recorder->respondData(200, ['datasets' => [
            ['code' => 'ibs-cbs-rates', 'version' => 3, 'changed_at' => '2026-11-02T10:00:00Z'],
            ['code' => 'nfse-services', 'version' => 1, 'changed_at' => '2026-10-01T00:00:00Z'],
        ]]);

        $result = $this->makeClient()->taxReferenceVersions();

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/versions');
        self::assertTrue($result->isSuccess());
        self::assertSame('2026-11-02T10:00:00Z', $result->datasets[0]->changed_at);
        self::assertSame(['ibs-cbs-rates' => 3, 'nfse-services' => 1], $result->versions());
    }

    public function test_resolve_sends_the_items_and_parses_every_block(): void
    {
        $this->recorder->respondData(200, [
            'versions' => ['ibs-cbs-rates' => 2, 'ibs-cbs-classifications' => 1, 'nfse-services' => 1, 'parameters' => 1],
            'items' => [
                [
                    'key' => '1',
                    'ibs_cbs' => [
                        'cbs_rate' => 0.9, 'ibs_uf_rate' => 0.1, 'ibs_mun_rate' => 0.0, 'is_simulated' => false,
                        'classification' => [
                            'c_class_trib' => '000001', 'cst' => '000', 'name' => 'Tributacao integral', 'p_red_ibs' => 0.0, 'p_red_cbs' => 0.0,
                            'ind_g_trib_regular' => false, 'ind_g_cred_pres_oper' => false, 'ind_g_mono' => false, 'ind_g_red' => false, 'ind_g_dif' => false,
                        ],
                    ],
                    'nfse_service' => [
                        'c_trib_nac' => '010101', 'item' => '01', 'subitem' => '01', 'split' => '01',
                        'description' => 'Analise e desenvolvimento de sistemas', 'incidence' => 'PRESTADOR',
                        'requires_construction' => false, 'requires_event' => false, 'pj_taker_responsible' => false,
                    ],
                    'nfse_correlations' => [],
                    'parameters' => ['gov_purchase_reducer' => 0, 'simples_ibs_cbs_from' => '2027-01-04', 'withholding' => [], 'iss_rate_limits' => ['min' => 2, 'max' => 5]],
                    'warnings' => [],
                ],
                [
                    'key' => '2',
                    'ibs_cbs' => ['cbs_rate' => 0.9, 'ibs_uf_rate' => 0.1, 'ibs_mun_rate' => 0.0, 'is_simulated' => true, 'classification' => null],
                    'nfse_service' => null,
                    'parameters' => null,
                    'warnings' => ['IBS_CBS_RATE_SIMULATED', 'NFSE_SERVICE_NOT_FOUND'],
                ],
            ],
        ]);

        $result = $this->makeClient()->taxReferenceResolve(FiscalNfseSdkTaxReferenceResolveDto::from(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_dest' => 'PR', 'c_mun_dest' => '4106902', 'c_class_trib' => '000001', 'c_trib_nac' => '010101', 'nbs' => '115022000'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_dest' => FiscalNfseSdkUfEnum::EX, 'c_trib_nac' => '999999', 'nbs' => null],
        ]]));

        $this->assertApiRequest($this->recorder->last(), 'POST', '/tax-reference/resolve');
        self::assertSame(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_dest' => 'PR', 'c_mun_dest' => '4106902', 'c_class_trib' => '000001', 'c_trib_nac' => '010101', 'nbs' => '115022000'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_dest' => 'EX', 'c_trib_nac' => '999999'],
        ]], $this->recorder->last()->json());

        self::assertSame(2, $result->versions['ibs-cbs-rates']);
        $first = $result->items[0];
        self::assertSame('1', $first->key);
        self::assertSame(0.9, $first->ibs_cbs?->cbs_rate);
        self::assertSame('000', $first->ibs_cbs?->classification?->cst);
        self::assertFalse($first->ibs_cbs?->classification?->ind_g_mono);
        self::assertSame('PRESTADOR', $first->nfse_service?->incidence);
        self::assertSame(0.0, $first->parameters?->gov_purchase_reducer);
        self::assertSame('2027-01-04', $first->parameters?->simples_ibs_cbs_from);
        self::assertSame([], $first->warnings);

        $second = $result->items[1];
        self::assertTrue($second->ibs_cbs?->is_simulated);
        self::assertNull($second->ibs_cbs?->classification);
        self::assertNull($second->nfse_service);
        self::assertSame(['IBS_CBS_RATE_SIMULATED', 'NFSE_SERVICE_NOT_FOUND'], $second->warnings);
    }

    public function test_resolve_invalid_input_does_not_call_the_api(): void
    {
        $item = new FiscalNfseSdkTaxReferenceResolveItemDto();
        $item->key = '1';
        $item->date = '02/11/2026';
        $item->uf_dest = FiscalNfseSdkUfEnum::RJ;
        $item->c_mun_dest = '330455';
        $item->c_trib_nac = '0101';
        $item->nbs = '1.1502.20.00';
        $dto = new FiscalNfseSdkTaxReferenceResolveDto();
        $dto->items = [$item];

        $result = $this->makeClient()->taxReferenceResolve($dto);

        self::assertSame(FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertArrayHasKey('items.0.date', $result->errors);
        self::assertArrayHasKey('items.0.c_mun_dest', $result->errors);
        self::assertArrayHasKey('items.0.c_trib_nac', $result->errors);
        self::assertArrayHasKey('items.0.nbs', $result->errors);
        self::assertSame([], $this->recorder->requests);
        self::assertArrayHasKey('items', $this->makeClient()->taxReferenceResolve(new FiscalNfseSdkTaxReferenceResolveDto())->errors);
    }

    public function test_list_sends_dataset_and_filter_and_parses_the_page(): void
    {
        $row = ['c_trib_nac' => '010101', 'description' => 'Analise e desenvolvimento de sistemas', 'valid_from' => '2026-01-01', 'valid_to' => null];
        $this->recorder->respondData(200, [
            'items' => [$row], 'current_page' => 2, 'per_page' => 50, 'paginate_type' => 1,
            'has_next_page' => true, 'next_page' => '3', 'last_page' => 3, 'total_count' => 120,
        ]);

        $page = $this->makeClient()->taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum::NFSE_SERVICES, FiscalNfseSdkTaxReferenceListFilterDto::from([
            'date' => '2026-11-02', 'updated_since' => '2026-10-01T00:00:00Z', 'page' => '2', 'per_page' => 50,
        ]));

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/nfse-services');
        self::assertSame(['date' => '2026-11-02', 'updated_since' => '2026-10-01T00:00:00Z', 'per_page' => 50, 'page' => '2'], $this->recorder->last()->queries);
        self::assertSame([$row], $page->items);
        self::assertSame(120, $page->total_count);
        self::assertTrue($page->hasNextPage());
    }

    public function test_list_accepts_every_dataset_and_a_raw_code(): void
    {
        foreach ([...FiscalNfseSdkTaxReferenceDatasetEnum::cases(), 'dataset-do-futuro'] as $dataset) {
            $this->recorder->respondData(200, ['items' => [], 'current_page' => 1, 'per_page' => 100, 'paginate_type' => 1, 'has_next_page' => false]);

            $page = $this->makeClient()->taxReferenceList($dataset);

            $code = $dataset instanceof FiscalNfseSdkTaxReferenceDatasetEnum ? $dataset->value : $dataset;
            $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/'.$code);
            self::assertTrue($page->isSuccess());
        }
    }

    public function test_list_rejects_an_updated_since_with_offset(): void
    {
        $filter = new FiscalNfseSdkTaxReferenceListFilterDto();
        $filter->updated_since = '2026-10-01T00:00:00-03:00';

        $page = $this->makeClient()->taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum::NBS, $filter);

        self::assertArrayHasKey('updated_since', $page->errors);
        self::assertSame([], $this->recorder->requests);
    }

    public function test_municipal_agreement(): void
    {
        $this->recorder->respondData(200, [
            'c_mun' => '4106902', 'tp_amb' => '2', 'found' => true, 'tipo_convenio' => 1,
            'aderente_ambiente_nacional' => true, 'aderente_emissor_nacional' => true,
            'situacao_emissao_padrao_contribuintes_rfb' => 1, 'aderente_man' => false, 'mensagem' => null,
            'fetched_at' => '2026-11-02T10:00:00Z', 'stale' => false, 'available' => true,
        ]);

        $result = $this->makeClient()->taxReferenceMunicipalAgreement(
            FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto::make('4106902', FiscalNfseSdkTpAmbEnum::HOMOLOGATION, self::ISSUER_ID),
        );

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/municipal-agreements');
        self::assertSame(['c_mun' => '4106902', 'tp_amb' => '2', 'issuer_public_id' => self::ISSUER_ID], $this->recorder->last()->queries);
        self::assertTrue($result->agreement?->aderente_emissor_nacional);
        self::assertFalse($result->agreement?->stale);
    }

    public function test_municipal_parameter(): void
    {
        $this->recorder->respondData(200, [
            'c_mun' => '4106902', 'c_trib_nac' => '010101', 'competence' => '2026-11-01', 'agreement' => 'active',
            'rate' => 5.0, 'administered' => true, 'benefits' => [], 'fetched_at' => '2026-11-02T10:00:00Z',
            'stale' => false, 'available' => true,
        ]);

        $result = $this->makeClient()->taxReferenceMunicipalParameter(
            FiscalNfseSdkTaxReferenceMunicipalParameterFindDto::make('4106902', '010101', '2026-11-02'),
        );

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/municipal-parameters');
        self::assertSame(['c_mun' => '4106902', 'c_trib_nac' => '010101', 'competence' => '2026-11-02'], $this->recorder->last()->queries);
        self::assertSame(5.0, $result->parameter?->rate);
        self::assertTrue($result->parameter?->administered);
    }

    public function test_municipal_inputs_are_validated_on_make(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfseSdkTaxReferenceMunicipalParameterFindDto::make('41069', '0101', '2026-11');
    }
}
