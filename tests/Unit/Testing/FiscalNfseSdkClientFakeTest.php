<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Testing;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCancelReasonEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseSubstCMotivoEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTaxReferenceDatasetEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos\FiscalNfseSdkNfseSubstituteDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Testing\FiscalNfseSdkClientFake;
use Puzl\FiscalNfseSdk\Testing\FiscalNfseSdkFakeResponses;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use InvalidArgumentException;
use ReflectionClass;
use ReflectionMethod;

final class FiscalNfseSdkClientFakeTest extends FiscalNfseSdkTestCase
{
    public function test_every_operation_answers_a_plausible_success_by_default(): void
    {
        $fake = new FiscalNfseSdkClientFake();
        $create = FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create'));

        $result = $fake->nfseCreate($create);

        self::assertTrue($result->isAccepted());
        self::assertSame(FiscalNfseSdkClientFake::FAKE_NFSE_ID, $result->nfse?->public_id);
        self::assertSame('pedido-2026-004513', $result->nfse?->reference);
        self::assertSame('PENDING', $result->nfse?->status);
        self::assertSame(204, $fake->issuerDelete('x')->http_status);
        self::assertSame(FiscalNfseSdkClientFake::FAKE_PDF, $fake->nfseDanfse('x')->content);
        self::assertSame(FiscalNfseSdkClientFake::FAKE_PDF, $fake->nfsePreview($create)->content);
        self::assertSame($create, $fake->lastInput('nfsePreview'));
        self::assertSame([], $fake->nfseList()->items);
    }

    public function test_tables_cover_every_operation_of_the_contract(): void
    {
        $operations = array_values(array_filter(
            array_map(static fn (ReflectionMethod $method): string => $method->getName(), (new ReflectionClass(\Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface::class))->getMethods()),
            static fn (string $name): bool => ! in_array($name, ['isConfigured', 'withActor'], true),
        ));
        sort($operations);

        $returnDto = array_keys(FiscalNfseSdkFakeResponses::RETURN_DTO);
        $successStatus = array_keys(FiscalNfseSdkFakeResponses::SUCCESS_STATUS);
        sort($returnDto);
        sort($successStatus);

        self::assertSame($operations, $returnDto);
        self::assertSame($operations, $successStatus);
    }

    public function test_queued_responses_are_consumed_in_order_and_the_last_repeats(): void
    {
        $fake = (new FiscalNfseSdkClientFake())
            ->respondWithError('nfseFind', 'FNS-2001', 409)
            ->respond('nfseFind', ['nfse' => ['public_id' => 'A', 'status' => 'AUTHORIZED']]);

        self::assertSame(FiscalNfseSdkErrorCodeEnum::REFERENCE_IN_PROGRESS, $fake->nfseFind('A')->getErrorCode());
        self::assertSame('AUTHORIZED', $fake->nfseFind('A')->nfse?->status);
        self::assertSame(200, $fake->nfseFind('A')->http_status);
    }

    public function test_closure_receives_the_call_arguments(): void
    {
        $fake = (new FiscalNfseSdkClientFake())->respond(
            'nfseCancel',
            static fn (string $id, FiscalNfseSdkNfseCancelDto $input): array => ['event' => ['public_id' => $id, 'x_motivo' => $input->x_motivo]],
        );

        $result = $fake->nfseCancel('01J8ZK3F2Q9W6C4D7E1H5M8N0P', FiscalNfseSdkNfseCancelDto::make(FiscalNfseSdkNfseCancelReasonEnum::OTHER, 'Cliente desistiu do servico'));

        self::assertSame('01J8ZK3F2Q9W6C4D7E1H5M8N0P', $result->event?->public_id);
        self::assertSame('Cliente desistiu do servico', $result->event?->x_motivo);
        self::assertSame(202, $result->http_status);
    }

    public function test_tax_reference_operations(): void
    {
        $fake = new FiscalNfseSdkClientFake();
        $input = FiscalNfseSdkTaxReferenceResolveDto::from(['items' => [
            ['key' => 'a', 'date' => '2026-11-02', 'uf_dest' => 'PR', 'c_trib_nac' => '010101'],
            ['key' => 'b', 'date' => '2026-11-02', 'uf_dest' => 'EX'],
        ]]);
        $filter = FiscalNfseSdkTaxReferenceListFilterDto::from(['page' => '2']);

        self::assertSame([], $fake->taxReferenceVersions()->datasets);
        $default = $fake->taxReferenceResolve($input);
        self::assertSame(['a', 'b'], array_map(static fn ($item): ?string => $item->key, $default->items));
        self::assertNull($default->items[0]->ibs_cbs);
        self::assertNull($default->items[0]->nfse_service);
        self::assertSame([], $fake->taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum::NFSE_SERVICES, $filter)->items);
        self::assertSame($input, $fake->lastInput('taxReferenceResolve'));
        self::assertSame($filter, $fake->lastInput('taxReferenceList'));
        self::assertSame([FiscalNfseSdkTaxReferenceDatasetEnum::NFSE_SERVICES, $filter], $fake->lastArgs('taxReferenceList'));

        $fake->respond('taxReferenceResolve', [
            'versions' => ['ibs-cbs-rates' => 3],
            'items' => [['key' => 'a', 'ibs_cbs' => ['cbs_rate' => 0.9], 'warnings' => ['IBS_CBS_RATE_SIMULATED']]],
        ]);
        $result = $fake->taxReferenceResolve($input);

        self::assertSame(200, $result->http_status);
        self::assertSame(3, $result->versions['ibs-cbs-rates']);
        self::assertSame(0.9, $result->items[0]->ibs_cbs?->cbs_rate);
        self::assertSame(['IBS_CBS_RATE_SIMULATED'], $result->items[0]->warnings);
        self::assertSame(2, $fake->callCount('taxReferenceResolve'));

        $agreement = $fake->taxReferenceMunicipalAgreement(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto::make('4106902', FiscalNfseSdkTpAmbEnum::HOMOLOGATION));
        self::assertSame('4106902', $agreement->agreement?->c_mun);
        self::assertTrue($agreement->agreement?->aderente_emissor_nacional);
        $parameter = $fake->taxReferenceMunicipalParameter(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto::make('4106902', '010101', '2026-11-02'));
        self::assertSame('unknown', $parameter->parameter?->agreement);
    }

    public function test_substitute_returns_a_new_pending_note_pointing_to_the_original(): void
    {
        $fake = new FiscalNfseSdkClientFake();

        $result = $fake->nfseSubstitute('01J8ZK3F2Q9W6C4D7E1H5M8N0P', FiscalNfseSdkNfseSubstituteDto::make(
            FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')),
            FiscalNfseSdkNfseSubstCMotivoEnum::OTHER,
            'Valor do servico informado errado',
        ));

        self::assertSame(201, $result->http_status);
        self::assertSame(FiscalNfseSdkClientFake::FAKE_SUBSTITUTE_ID, $result->nfse?->public_id);
        self::assertSame('PENDING', $result->nfse?->status);
        self::assertSame(FiscalNfseSdkClientFake::FAKE_CH_NFSE, $result->nfse?->subst_ch_substda);
        self::assertSame('99', $result->nfse?->subst_c_motivo);
    }

    public function test_dto_of_the_wrong_class_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FiscalNfseSdkClientFake())->respond('nfseFind', new FiscalNfseSdkIssuerResultDto());
    }

    public function test_unknown_operation_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FiscalNfseSdkClientFake())->respond('nfseEmitir', []);
    }

    public function test_with_actor_is_recorded_on_each_call(): void
    {
        $fake = new FiscalNfseSdkClientFake();

        $fake->nfseTimeline('A');
        self::assertSame($fake, $fake->withActor('acme:user:7', 'José'));
        $fake->nfseTimeline('B');
        $xml = $fake->nfseTimelineXml('B', 46);

        self::assertNull($fake->calls('nfseTimeline')[0]['actor']);
        self::assertSame(['id' => 'acme:user:7', 'name' => 'José'], $fake->lastActor('nfseTimeline'));
        self::assertSame(['id' => 'acme:user:7', 'name' => 'José'], $fake->lastActor('nfseTimelineXml'));
        self::assertSame([], $fake->nfseTimeline('C')->items);
        self::assertSame(FiscalNfseSdkClientFake::FAKE_XML, $xml->content);
        self::assertSame(['B', 46], $fake->lastArgs('nfseTimelineXml'));
        self::assertNull($fake->withActor(null, null)->reset()->lastActor('nfseTimeline'));
    }

    public function test_calls_are_recorded(): void
    {
        $fake = new FiscalNfseSdkClientFake();
        $cancel = FiscalNfseSdkNfseCancelDto::make(FiscalNfseSdkNfseCancelReasonEnum::OTHER, 'Cliente desistiu do servico');

        $fake->nfseFind('A', FiscalNfseSdkNfseIncludeEnum::ITEMS);
        $fake->nfseCancel('A', $cancel);
        $fake->nfseFind('B');

        self::assertSame(3, $fake->callCount());
        self::assertSame(2, $fake->callCount('nfseFind'));
        self::assertSame(['B'], $fake->lastArgs('nfseFind'));
        self::assertSame('B', $fake->lastInput('nfseFind'));
        self::assertSame($cancel, $fake->lastInput('nfseCancel'));
        self::assertNull($fake->lastInput('nfseSync'));

        $fake->reset();
        self::assertSame(0, $fake->callCount());
    }

    public function test_a_ready_dto_is_returned_as_is(): void
    {
        $dto = FiscalNfseSdkNfseResultDto::from(['http_status' => 200, 'nfse' => ['public_id' => 'X']]);

        self::assertSame($dto, (new FiscalNfseSdkClientFake())->respond('nfseSync', $dto)->nfseSync('X'));
    }

    public function test_webhook_verify_parses_the_body_without_checking_signature(): void
    {
        $body = (string) json_encode(['id' => '01J9', 'type' => 'nfse.canceled', 'tp_amb' => '1', 'data' => ['public_id' => 'N']]);

        $event = (new FiscalNfseSdkClientFake())->webhookEventVerify(FiscalNfseSdkWebhookEventVerifyDto::fromHeaders($body, []));

        self::assertTrue($event->isSuccess());
        self::assertSame('nfse.canceled', $event->type);
        self::assertSame('N', $event->nfse()?->public_id);
    }

    public function test_invalid_input_dto_fails_like_the_real_client(): void
    {
        $fake = (new FiscalNfseSdkClientFake())->respond('nfseCancel', ['event' => ['public_id' => 'A']]);
        $dto = new FiscalNfseSdkNfseCancelDto();
        $dto->x_motivo = 'curta';

        $result = $fake->nfseCancel('A', $dto);

        self::assertSame(FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertArrayHasKey('x_motivo', $result->errors);
        self::assertSame(1, $fake->callCount('nfseCancel'));
    }

    public function test_configured_flag(): void
    {
        $fake = new FiscalNfseSdkClientFake();
        $fake->configured = false;

        self::assertFalse($fake->isConfigured());
    }
}
