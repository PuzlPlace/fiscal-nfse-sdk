<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCancelReasonEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseSubstCMotivoEnum;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfseListFilterDto;
use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos\FiscalNfseSdkNfseSubstituteDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use Puzl\PzDto\Exceptions\PzDtoValidationException;

final class NfseOperationsTest extends FiscalNfseSdkTestCase
{
    private const CH_NFSE = '41069022212345678000195000000000123426090000000017';

    public function test_create_posts_the_payload_and_maps_the_nfse(): void
    {
        $this->recorder->respondData(201, [...$this->fixture('nfse_view'), 'status' => 'PENDING'], 'NFS-e aceita para emissao.');

        $result = $this->makeClient()->nfseCreate(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfses');
        self::assertSame('pedido-2026-004513', $request->json()['reference']);
        self::assertSame('TAKER', $request->json()['nfse_parties'][0]['role']);
        self::assertSame('12.5', $request->json()['nfse_items'][0]['unit_price']);

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->isAccepted());
        self::assertSame(201, $result->http_status);
        self::assertSame('NFS-e aceita para emissao.', $result->message);
        self::assertSame(FiscalNfseSdkNfseStatusEnum::PENDING, $result->nfse?->statusEnum());
        self::assertSame('TOMADOR DE SERVICOS LTDA', $result->nfse?->nfse_parties[0]->x_nome);
        self::assertSame('100', $result->nfse?->provider_result?->code);
    }

    public function test_create_replay_of_finished_note_is_200(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfse_view'));

        $result = $this->makeClient()->nfseCreate(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        self::assertTrue($result->isSuccess());
        self::assertFalse($result->isAccepted());
        self::assertSame('AUTHORIZED', $result->nfse?->status);
        self::assertSame(self::CH_NFSE, $result->nfse?->ch_nfse);
    }

    public function test_find_sends_include_as_csv(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfse_view'));

        $result = $this->makeClient()->nfseFind(self::NFSE_ID, FiscalNfseSdkNfseIncludeEnum::ITEMS, FiscalNfseSdkNfseIncludeEnum::EVENTS, FiscalNfseSdkNfseIncludeEnum::ITEMS);

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfses/'.self::NFSE_ID);
        self::assertSame(['include' => 'nfse_items,nfse_events'], $request->queries);
        self::assertSame(self::NFSE_ID, $result->nfse?->public_id);
        self::assertSame('125.00', $result->nfse?->nfse_items[0]->total);
    }

    public function test_find_without_include_sends_no_query(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfse_view'));

        $this->makeClient()->nfseFind(self::NFSE_ID);

        self::assertSame([], $this->recorder->last()->queries);
    }

    public function test_path_parameters_are_escaped(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');

        $this->makeClient()->nfseFind('../issuers?x=1');

        self::assertSame(self::BASE_URL.'/api/fiscal/nfses/..%2Fissuers%3Fx%3D1', $this->recorder->last()->endpoint);
    }

    public function test_list_sends_filters_and_maps_the_page(): void
    {
        $item = ['public_id' => self::NFSE_ID, 'status' => 'AUTHORIZED', 'serie' => 1, 'n_dps' => 1234, 'n_nfse' => 123, 'v_serv' => '150.00'];
        $this->recorder->respondData(200, [
            'items' => [$item],
            'current_page' => 0,
            'per_page' => 50,
            'paginate_type' => 0,
            'has_next_page' => true,
            'next_page' => 'eyJjdXJzb3IiOjF9',
            'last_page' => 0,
            'total_count' => 0,
        ]);

        $page = $this->makeClient()->nfseList(FiscalNfseSdkNfseListFilterDto::from([
            'limit' => 50,
            'status' => ['AUTHORIZED', 'CANCELED'],
            'from' => '2026-09-01T03:00:00Z',
            'taker_document' => '11222333000181',
        ]));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfses');
        self::assertSame([
            'limit' => 50,
            'status' => ['AUTHORIZED', 'CANCELED'],
            'from' => '2026-09-01T03:00:00Z',
            'taker_document' => '11222333000181',
        ], $request->queries);

        self::assertCount(1, $page->items);
        self::assertSame('150.00', $page->items[0]->v_serv);
        self::assertSame(123, $page->items[0]->n_nfse);
        self::assertTrue($page->hasNextPage());
        self::assertSame('eyJjdXJzb3IiOjF9', $page->next_page);
    }

    public function test_list_without_filter(): void
    {
        $this->recorder->respondData(200, ['items' => [], 'has_next_page' => false, 'next_page' => '']);

        $page = $this->makeClient()->nfseList();

        self::assertSame([], $this->recorder->last()->queries);
        self::assertFalse($page->hasNextPage());
    }

    public function test_cancel_sends_reason_and_maps_the_event(): void
    {
        $event = [
            'public_id' => self::EVENT_ID, 'origin' => 'API', 'tp_evento' => '101101', 'n_seq_evento' => 1,
            'status' => 'PENDING', 'c_motivo' => '2', 'x_motivo' => 'Servico nao foi prestado ao cliente',
            'created_at' => '2026-10-01T12:00:00Z',
        ];
        $this->recorder->respondData(202, $event, 'Cancelamento aceito.');

        $result = $this->makeClient()->nfseCancel(self::NFSE_ID, FiscalNfseSdkNfseCancelDto::make(
            FiscalNfseSdkNfseCancelReasonEnum::SERVICE_NOT_PROVIDED,
            'Servico nao foi prestado ao cliente',
        ));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfses/'.self::NFSE_ID.'/cancel');
        self::assertSame(['c_motivo' => '2', 'x_motivo' => 'Servico nao foi prestado ao cliente'], $request->json());
        self::assertTrue($result->isAccepted());
        self::assertSame(self::EVENT_ID, $result->event?->public_id);
        self::assertSame(FiscalNfseSdkNfseEventStatusEnum::PENDING, $result->event?->statusEnum());
    }

    public function test_cancel_with_short_reason_never_leaves_the_sdk(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfseSdkNfseCancelDto::make(FiscalNfseSdkNfseCancelReasonEnum::OTHER, 'curto');
    }

    public function test_substitute_sends_a_flat_body_and_returns_the_new_note(): void
    {
        $this->recorder->respondData(201, [...$this->fixture('nfse_view'), 'public_id' => self::EVENT_ID, 'status' => 'PENDING', 'subst_ch_substda' => self::CH_NFSE]);

        $result = $this->makeClient()->nfseSubstitute(self::NFSE_ID, FiscalNfseSdkNfseSubstituteDto::make(
            FiscalNfseSdkNfseCreateDto::from([...$this->fixture('nfse_create'), 'reference' => 'pedido-2026-004513-s1']),
            FiscalNfseSdkNfseSubstCMotivoEnum::OTHER,
            'Valor do servico informado errado',
        ));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfses/'.self::NFSE_ID.'/substitute');
        $body = $request->json();
        self::assertSame('pedido-2026-004513-s1', $body['reference']);
        self::assertSame('99', $body['subst_c_motivo']);
        self::assertSame('Valor do servico informado errado', $body['subst_x_motivo']);
        self::assertArrayNotHasKey('nfse', $body);
        self::assertSame(self::EVENT_ID, $result->nfse?->public_id);
        self::assertSame(self::CH_NFSE, $result->nfse?->subst_ch_substda);
    }

    public function test_substitute_validation_errors_use_the_api_field_names(): void
    {
        $dto = new FiscalNfseSdkNfseSubstituteDto();
        $dto->nfse = FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create'));
        $dto->nfse->reference = null;
        $dto->subst_c_motivo = FiscalNfseSdkNfseSubstCMotivoEnum::OTHER;
        $dto->subst_x_motivo = 'Valor do servico informado errado';

        $result = $this->makeClient()->nfseSubstitute(self::NFSE_ID, $dto);

        self::assertSame([], $this->recorder->requests);
        self::assertSame('FNS-3001', $result->error_code);
        self::assertArrayHasKey('reference', $result->errors);
    }

    public function test_sync_and_discard_post_without_body(): void
    {
        $this->recorder->respondData(202, $this->fixture('nfse_view'));
        $this->recorder->respondData(200, [...$this->fixture('nfse_view'), 'status' => 'DISCARDED']);
        $client = $this->makeClient();

        $client->nfseSync(self::NFSE_ID);
        $discard = $client->nfseDiscard(self::NFSE_ID);

        $this->assertApiRequest($this->recorder->requests[0], 'POST', '/fiscal/nfses/'.self::NFSE_ID.'/sync');
        self::assertSame([], $this->recorder->requests[0]->body);
        $this->assertApiRequest($this->recorder->requests[1], 'POST', '/fiscal/nfses/'.self::NFSE_ID.'/discard');
        self::assertSame(FiscalNfseSdkNfseStatusEnum::DISCARDED, $discard->nfse?->statusEnum());
    }

    public function test_xml_keeps_bytes_and_names_the_file_by_the_key(): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><NFSe versao="1.01"><infNFSe Id="NFS'.self::CH_NFSE.'"><nNFSe>123</nNFSe></infNFSe></NFSe>';
        $this->recorder->respond(200, $xml);

        $file = $this->makeClient()->nfseXml(self::NFSE_ID);

        $this->assertApiRequest($this->recorder->last(), 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/xml', 'application/xml');
        self::assertTrue($file->isSuccess());
        self::assertSame($xml, $file->content);
        self::assertSame('application/xml', $file->content_type);
        self::assertSame(self::CH_NFSE.'.xml', $file->filename);
        self::assertSame(sprintf('(%d bytes)', strlen($xml)), $file->toArray()['content']);
    }

    public function test_xml_of_a_note_without_nfse_is_named_by_the_dps(): void
    {
        $this->recorder->respond(200, '<DPS versao="1.01"><infDPS Id="DPS410690221234567800019500001000000000001234"/></DPS>');

        $file = $this->makeClient()->nfseXml(self::NFSE_ID);

        self::assertSame('DPS410690221234567800019500001000000000001234.xml', $file->filename);
    }

    public function test_danfse_saves_to_disk(): void
    {
        $this->recorder->respond(200, "%PDF-1.4\n...");

        $file = $this->makeClient()->nfseDanfse(self::NFSE_ID);

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/danfse', 'application/pdf');
        self::assertSame([], $request->queries);

        $path = tempnam(sys_get_temp_dir(), 'danfse');
        self::assertTrue($file->saveTo($path));
        self::assertSame("%PDF-1.4\n...", file_get_contents($path));
        unlink($path);
    }

    public function test_preview_posts_the_create_payload_and_returns_the_pdf(): void
    {
        $this->recorder->respond(200, "%PDF-1.4\n...");

        $file = $this->makeClient()->nfsePreview(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfses/preview', 'application/pdf');
        self::assertSame('pedido-2026-004513', $request->json()['reference']);
        self::assertTrue($file->isSuccess());
        self::assertSame("%PDF-1.4\n...", $file->content);
        self::assertSame('application/pdf', $file->content_type);
        self::assertSame('preview.pdf', $file->filename);
    }

    public function test_preview_validation_error_keeps_the_fields(): void
    {
        $this->recorder->respondError(422, 'FNS-3001', 'A DPS nao passou na validacao do leiaute.', ['c_trib_nac' => ['Codigo invalido.']]);

        $file = $this->makeClient()->nfsePreview(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        self::assertTrue($file->has_error);
        self::assertSame(422, $file->http_status);
        self::assertSame(['c_trib_nac' => ['Codigo invalido.']], $file->errors);
        self::assertSame('', $file->content);
    }

    public function test_file_error_comes_from_the_json_envelope(): void
    {
        $this->recorder->respondError(409, 'FNS-5001', 'Operacao nao permitida no estado atual da NFS-e.');

        $file = $this->makeClient()->nfseXml(self::NFSE_ID);

        self::assertTrue($file->has_error);
        self::assertSame('FNS-5001', $file->error_code);
        self::assertSame('', $file->content);
        self::assertFalse($file->saveTo(sys_get_temp_dir().'/nao-deve-existir.xml'));
    }

    public function test_events_list_and_xml(): void
    {
        $event = [
            'public_id' => self::EVENT_ID, 'origin' => 'API', 'tp_evento' => '101101', 'n_seq_evento' => 1, 'status' => 'REGISTERED',
            'links' => ['xml' => '/x'], 'created_at' => '2026-10-01T12:00:00Z',
        ];
        $this->recorder->respondData(200, [$event]);
        $this->recorder->respond(200, '<evento versao="1.01"><infEvento Id="EVT'.self::CH_NFSE.'101101001"/></evento>');
        $client = $this->makeClient();

        $events = $client->nfseEventList(self::NFSE_ID);
        $xml = $client->nfseEventXml(self::NFSE_ID, self::EVENT_ID);

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/events');
        $this->assertApiRequest($this->recorder->requests[1], 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/events/'.self::EVENT_ID.'/xml', 'application/xml');

        self::assertSame('REGISTERED', $events->items[0]->status);
        self::assertSame('/x', $events->items[0]->links?->xml);
        self::assertSame(self::CH_NFSE.'-101101-1.xml', $xml->filename);
    }

    public function test_timeline_maps_items_and_downloads_the_step_xml(): void
    {
        $step = [
            'id' => 's12', 'kind' => 'step', 'step' => 'AUTHORIZED', 'status_from' => 'IN_QUERY', 'status_to' => 'AUTHORIZED',
            'reason' => null, 'message' => null, 'code' => '100', 'service' => null, 'attempt' => null, 'outcome' => null,
            'http_status' => null, 'error' => null, 'nfse_event_public_id' => null, 'related_nfse_public_id' => null,
            'actor_id' => 'acme:user:7', 'actor_name' => 'José', 'xml_log_id' => null, 'response_xml_log_id' => null,
            'created_at' => '2026-10-01T12:00:01Z', 'finished_at' => null,
        ];
        $exchange = [
            'id' => 'x45', 'kind' => 'exchange', 'step' => 'REQUEST', 'service' => 'EMIT', 'attempt' => 2,
            'outcome' => 'RESPONSE', 'http_status' => 201, 'xml_log_id' => 45, 'response_xml_log_id' => 46,
            'created_at' => '2026-10-01T12:00:00Z', 'finished_at' => '2026-10-01T12:00:01Z',
        ];
        $this->recorder->respondData(200, [$step, $exchange]);
        $this->recorder->respond(200, '<NFSe/>');
        $client = $this->makeClient();

        $timeline = $client->nfseTimeline(self::NFSE_ID);
        $xml = $client->nfseTimelineXml(self::NFSE_ID, 46);

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/timeline');
        $this->assertApiRequest($this->recorder->requests[1], 'GET', '/fiscal/nfses/'.self::NFSE_ID.'/timeline/xml/46', 'application/xml');

        self::assertFalse($timeline->has_error);
        self::assertCount(2, $timeline->items);
        self::assertSame('s12', $timeline->items[0]->id);
        self::assertSame('AUTHORIZED', $timeline->items[0]->status_to);
        self::assertSame('José', $timeline->items[0]->actor_name);
        self::assertSame('exchange', $timeline->items[1]->kind);
        self::assertSame(2, $timeline->items[1]->attempt);
        self::assertSame(201, $timeline->items[1]->http_status);
        self::assertSame(46, $timeline->items[1]->response_xml_log_id);
        self::assertSame('2026-10-01T12:00:01Z', $timeline->items[1]->finished_at);
        self::assertSame('<NFSe/>', $xml->content);
        self::assertSame('application/xml', $xml->content_type);
        self::assertSame(self::NFSE_ID.'-46.xml', $xml->filename);
    }

    public function test_timeline_of_unknown_nfse_is_404(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');

        $timeline = $this->makeClient()->nfseTimeline('x');

        self::assertTrue($timeline->has_error);
        self::assertSame(404, $timeline->http_status);
        self::assertSame([], $timeline->items);
    }

    public function test_with_actor_sends_the_actor_headers_on_a_copy(): void
    {
        $this->recorder->respondData(200, [])->respondData(200, [])->respondData(200, []);
        $client = $this->makeClient();
        $name = 'José da Silva '.str_repeat('ç', 200);

        $actor = $client->withActor('acme:user:'.str_repeat('9', 200), $name);
        $actor->nfseTimeline(self::NFSE_ID);
        $client->nfseTimeline(self::NFSE_ID);
        $actor->nfseEventList(self::NFSE_ID);

        self::assertNotSame($client, $actor);
        $sent = $this->recorder->requests[0];
        self::assertSame(100, strlen((string) $sent->header('X-Actor-Id')));
        $encoded = (string) $sent->header('X-Actor-Name');
        self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]+$/', $encoded);
        self::assertSame(mb_substr($name, 0, 150), base64_decode(strtr($encoded, '-_', '+/'), true));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Id'));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Name'));
        self::assertSame($encoded, $this->recorder->requests[2]->header('X-Actor-Name'));
    }

    public function test_with_actor_omits_empty_values_and_does_not_stack(): void
    {
        $this->recorder->respondData(200, [])->respondData(200, []);
        $client = $this->makeClient()->withActor('acme:user:1', 'Ana');

        $client->withActor(null, '')->nfseTimeline(self::NFSE_ID);
        $client->withActor('', 'Bia')->nfseTimeline(self::NFSE_ID);

        self::assertNull($this->recorder->requests[0]->header('X-Actor-Id'));
        self::assertNull($this->recorder->requests[0]->header('X-Actor-Name'));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Id'));
        self::assertSame('Qmlh', $this->recorder->requests[1]->header('X-Actor-Name'));
    }

    /** Filtro de período só em UTC `...Z`: data sem hora ou com offset é recusada antes da chamada. */
    public function test_list_period_filter_accepts_only_utc(): void
    {
        foreach (['2026-09-01', '2026-09-01T00:00:00-03:00'] as $value) {
            try {
                FiscalNfseSdkNfseListFilterDto::from(['from' => $value]);
                self::fail("aceitou {$value}");
            } catch (PzDtoValidationException) {
                self::assertTrue(true);
            }
        }
    }
}
