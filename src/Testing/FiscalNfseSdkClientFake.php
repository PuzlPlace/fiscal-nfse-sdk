<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Testing;

use Closure;
use InvalidArgumentException;
use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTaxReferenceDatasetEnum;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerListFilterDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerPageResultDto;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos\FiscalNfseSdkIssuerUpsertDto;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseEventList\Dtos\FiscalNfseSdkNfseEventListResultDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfseListFilterDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfsePageResultDto;
use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos\FiscalNfseSdkNfseSubstituteDto;
use Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos\FiscalNfseSdkNfseTimelineResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseEventResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse\FiscalNfseSdkNfseViewDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferencePageResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos\FiscalNfseSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventListFilterDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventPageResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfseSdkWebhookEventResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos\FiscalNfseSdkWebhookTestResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyResultDto;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;

/**
 * Implementação em memória do SDK, para os testes do projeto consumidor.
 *
 * O dublê vive no nível do contrato, e não do transporte: quem testa o próprio produto
 * programa "a emissão voltou 409 FNS-2001" em vez de montar o corpo que o Fiscal-nfse devolveria.
 *
 * - Sem nada programado, toda operação responde sucesso plausível, com o status real da
 *   operação (201 na emissão, 204 no delete, 201 nos upserts — "criado"). Os dados enviados voltam no recurso: a nota
 *   emitida traz a `reference` e o `issuer_id` do DTO.
 * - DTO de entrada inválido volta `FNS-3001`, como no client real.
 * - `webhookEventVerify` não confere assinatura: devolve o evento do corpo enviado.
 * - Respostas programadas formam uma fila por operação; a última se repete.
 * - `withActor()` não copia o dublê: guarda o ator, e cada chamada registrada leva o ator
 *   vigente (`lastActor()`).
 */
final class FiscalNfseSdkClientFake implements FiscalNfseSdkClientInterface
{
    public const FAKE_ISSUER_ID = '01JFAKEEM1TENTE00000000001';

    public const FAKE_NFSE_ID = '01JFAKENFSE000000000000001';

    /** A nota que `nfseSubstitute()` emite no lugar da original. */
    public const FAKE_SUBSTITUTE_ID = '01JFAKESVBST1TVTA000000001';

    public const FAKE_EVENT_ID = '01JFAKEEVENT00000000000001';

    public const FAKE_WEBHOOK_ID = '01JFAKEWEBH00K000000000001';

    /** Chave de acesso fictícia da NFS-e (50 posições, formato válido). */
    public const FAKE_CH_NFSE = '35503082212345678000195000000000000126120000000017';

    /** Id fictício da DPS (`DPS` + 42 dígitos). */
    public const FAKE_DPS_ID = 'DPS355030821234567800019500001000000000000001';

    public const FAKE_XML = '<?xml version="1.0" encoding="UTF-8"?><NFSe versao="1.01" xmlns="http://www.sped.fazenda.gov.br/nfse"><!-- FiscalNfseSdkClientFake --></NFSe>';

    public const FAKE_PDF = "%PDF-1.4\n% FiscalNfseSdkClientFake\n%%EOF";

    /** @var array<string, array<int, FiscalNfseSdkResultDto|array<string, mixed>|Closure>> */
    private array $queue = [];

    /** @var array<int, array{method: string, args: array<int, mixed>, actor: array{id: ?string, name: ?string}|null}> */
    private array $calls = [];

    /** @var array{id: ?string, name: ?string}|null */
    private ?array $actor = null;

    /** O que `isConfigured()` responde. */
    public bool $configured = true;

    /**
     * Programa a resposta de uma operação.
     *
     * Chamadas sucessivas formam uma fila; quando ela se esgota, a última resposta se repete —
     * um teste que chama a mesma operação N vezes não precisa programar N respostas iguais.
     *
     * - DTO: precisa ser da classe que a operação devolve (recusado na hora, se não for);
     * - array: vira o DTO de retorno; sem `http_status`, ganha o de sucesso da operação;
     * - Closure: recebe os argumentos da chamada e devolve DTO ou array.
     *
     * @param  FiscalNfseSdkResultDto|array<string, mixed>|Closure(mixed ...): (FiscalNfseSdkResultDto|array<string, mixed>)  $response
     */
    public function respond(string $method, FiscalNfseSdkResultDto|array|Closure $response): self
    {
        $expected = $this->returnClass($method);

        if ($response instanceof FiscalNfseSdkResultDto && ! $response instanceof $expected) {
            throw new InvalidArgumentException(sprintf(
                'FiscalNfseSdkClientFake: "%s" devolve %s, não %s.',
                $method,
                $expected,
                $response::class,
            ));
        }

        $this->queue[$method][] = $response;

        return $this;
    }

    /**
     * Atalho para programar uma falha.
     *
     * @param  string  $errorCode  valor de FiscalNfseSdkErrorCodeEnum (`FNS-2001`...), ou um código
     *                             ainda desconhecido, para exercitar esse caminho
     * @param  array<string, array<int, string>>  $errors
     */
    public function respondWithError(
        string $method,
        string $errorCode,
        int $httpStatus,
        string $message = '',
        array $errors = [],
    ): self {
        return $this->respond($method, [
            'has_error' => true,
            'error_code' => $errorCode,
            'error_message' => $message,
            'errors' => $errors,
            'http_status' => $httpStatus,
        ]);
    }

    /**
     * Chamadas recebidas, na ordem — todas, ou só as de uma operação.
     *
     * @return array<int, array{method: string, args: array<int, mixed>, actor: array{id: ?string, name: ?string}|null}>
     */
    public function calls(?string $method = null): array
    {
        if ($method === null) {
            return $this->calls;
        }

        $this->returnClass($method);

        return array_values(array_filter($this->calls, static fn (array $call): bool => $call['method'] === $method));
    }

    public function callCount(?string $method = null): int
    {
        return count($this->calls($method));
    }

    /**
     * Argumentos da última chamada da operação, ou `null` se não houve.
     *
     * @return array<int, mixed>|null
     */
    public function lastArgs(string $method): ?array
    {
        $calls = $this->calls($method);

        return $calls === [] ? null : $calls[array_key_last($calls)]['args'];
    }

    /**
     * O DTO de entrada da última chamada (o último argumento que é DTO), ou o primeiro
     * argumento quando a operação só recebe ids. `null` se não houve chamada.
     */
    public function lastInput(string $method): mixed
    {
        $args = $this->lastArgs($method);

        if ($args === null || $args === []) {
            return null;
        }

        foreach (array_reverse($args) as $arg) {
            if (is_object($arg) && ! $arg instanceof \UnitEnum) {
                return $arg;
            }
        }

        return $args[0];
    }

    /**
     * Ator (`withActor()`) vigente na última chamada da operação; `null` sem ator ou sem chamada.
     *
     * @return array{id: ?string, name: ?string}|null
     */
    public function lastActor(string $method): ?array
    {
        $calls = $this->calls($method);

        return $calls === [] ? null : $calls[array_key_last($calls)]['actor'];
    }

    /** Zera fila, histórico e ator, para reaproveitar o dublê entre cenários. */
    public function reset(): self
    {
        $this->queue = [];
        $this->calls = [];
        $this->actor = null;

        return $this;
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    public function withActor(?string $id, ?string $name): static
    {
        $this->actor = ($id ?? '') === '' && ($name ?? '') === '' ? null : ['id' => $id, 'name' => $name];

        return $this;
    }

    // ------------------------------------------------------------------
    // Emitentes
    // ------------------------------------------------------------------

    public function issuerUpsert(FiscalNfseSdkIssuerUpsertDto $input): FiscalNfseSdkIssuerResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => ['issuer' => $this->issuer($input->toPayload())]);
    }

    public function issuerList(?FiscalNfseSdkIssuerListFilterDto $filter = null): FiscalNfseSdkIssuerPageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function issuerFind(string $publicId): FiscalNfseSdkIssuerResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => ['issuer' => $this->issuer(['public_id' => $publicId])]);
    }

    public function issuerDelete(string $publicId): FiscalNfseSdkResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => []);
    }

    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input): FiscalNfseSdkIssuerCertificateResultDto
    {
        return $this->resolve(__FUNCTION__, [$issuerPublicId, $input], fn (): array => ['certificate' => $this->certificate(1)]);
    }

    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfseSdkIssuerCertificateResultDto
    {
        return $this->resolve(__FUNCTION__, [$issuerPublicId, $certificateId], fn (): array => ['certificate' => $this->certificate($certificateId)]);
    }

    // ------------------------------------------------------------------
    // NFS-e
    // ------------------------------------------------------------------

    public function nfseCreate(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkNfseResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => [
            'nfse' => $this->nfse([...$input->toPayload(), 'public_id' => self::FAKE_NFSE_ID, 'status' => 'PENDING', 'ch_nfse' => null, 'n_nfse' => null]),
        ]);
    }

    public function nfseList(?FiscalNfseSdkNfseListFilterDto $filter = null): FiscalNfseSdkNfsePageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function nfseFind(string $publicId, FiscalNfseSdkNfseIncludeEnum ...$include): FiscalNfseSdkNfseResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, ...$include], fn (): array => [
            'nfse' => $this->nfse(['public_id' => $publicId, 'status' => 'AUTHORIZED']),
        ]);
    }

    public function nfseXml(string $publicId): FiscalNfseSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => self::FAKE_CH_NFSE.'.xml',
        ]);
    }

    public function nfseDanfse(string $publicId): FiscalNfseSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => [
            'content' => self::FAKE_PDF,
            'content_type' => 'application/pdf',
            'filename' => '',
        ]);
    }

    public function nfsePreview(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => [
            'content' => self::FAKE_PDF,
            'content_type' => 'application/pdf',
            'filename' => 'preview.pdf',
        ]);
    }

    public function nfseSync(string $publicId): FiscalNfseSdkNfseResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => [
            'nfse' => $this->nfse(['public_id' => $publicId, 'status' => 'IN_QUERY']),
        ]);
    }

    public function nfseCancel(string $publicId, FiscalNfseSdkNfseCancelDto $input): FiscalNfseSdkNfseEventResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $input], static fn (): array => ['event' => [
            'public_id' => self::FAKE_EVENT_ID,
            'origin' => 'API',
            'tp_evento' => '101101',
            'n_seq_evento' => 1,
            'status' => 'PENDING',
            'c_motivo' => $input->c_motivo?->value,
            'x_motivo' => $input->x_motivo,
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ]]);
    }

    public function nfseSubstitute(string $publicId, FiscalNfseSdkNfseSubstituteDto $input): FiscalNfseSdkNfseResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $input], fn (): array => [
            'nfse' => $this->nfse([
                ...($input->nfse?->toPayload() ?? []),
                'public_id' => self::FAKE_SUBSTITUTE_ID,
                'status' => 'PENDING',
                'ch_nfse' => null,
                'n_nfse' => null,
                'subst_ch_substda' => self::FAKE_CH_NFSE,
                'subst_c_motivo' => $input->subst_c_motivo?->value,
                'subst_x_motivo' => $input->subst_x_motivo,
            ]),
        ]);
    }

    public function nfseDiscard(string $publicId): FiscalNfseSdkNfseResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => [
            'nfse' => $this->nfse(['public_id' => $publicId, 'status' => 'DISCARDED', 'ch_nfse' => null, 'n_nfse' => null]),
        ]);
    }

    public function nfseEventList(string $nfsePublicId): FiscalNfseSdkNfseEventListResultDto
    {
        return $this->resolve(__FUNCTION__, [$nfsePublicId], static fn (): array => ['items' => []]);
    }

    public function nfseEventXml(string $nfsePublicId, string $eventPublicId): FiscalNfseSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$nfsePublicId, $eventPublicId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => self::FAKE_CH_NFSE.'-101101-1.xml',
        ]);
    }

    public function nfseTimeline(string $publicId): FiscalNfseSdkNfseTimelineResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => ['items' => []]);
    }

    public function nfseTimelineXml(string $publicId, int $xmlLogId): FiscalNfseSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $xmlLogId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => $publicId.'-'.$xmlLogId.'.xml',
        ]);
    }

    // ------------------------------------------------------------------
    // Tabelas de referência
    // ------------------------------------------------------------------

    public function taxReferenceVersions(): FiscalNfseSdkTaxReferenceVersionsResultDto
    {
        return $this->resolve(__FUNCTION__, [], static fn (): array => ['datasets' => []]);
    }

    public function taxReferenceResolve(FiscalNfseSdkTaxReferenceResolveDto $input): FiscalNfseSdkTaxReferenceResolveResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => [
            'versions' => [],
            'items' => array_map(static fn ($item): array => ['key' => $item->key, 'ibs_cbs' => null, 'nfse_service' => null, 'parameters' => null, 'warnings' => []], $input->items),
        ]);
    }

    public function taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum|string $dataset, ?FiscalNfseSdkTaxReferenceListFilterDto $filter = null): FiscalNfseSdkTaxReferencePageResultDto
    {
        return $this->resolve(__FUNCTION__, [$dataset, $filter], fn (): array => $this->emptyPage());
    }

    public function taxReferenceMunicipalAgreement(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto $input): FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => ['agreement' => [
            'c_mun' => $input->c_mun,
            'tp_amb' => $input->tp_amb?->value,
            'available' => true,
            'stale' => false,
            'found' => true,
            'aderente_emissor_nacional' => true,
            'fetched_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ]]);
    }

    public function taxReferenceMunicipalParameter(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto $input): FiscalNfseSdkTaxReferenceMunicipalParameterResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => ['parameter' => [
            'c_mun' => $input->c_mun,
            'c_trib_nac' => $input->c_trib_nac,
            'competence' => $input->competence,
            'agreement' => 'unknown',
            'benefits' => [],
            'fetched_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'available' => true,
            'stale' => false,
        ]]);
    }

    // ------------------------------------------------------------------
    // Webhooks
    // ------------------------------------------------------------------

    public function webhookEventList(?FiscalNfseSdkWebhookEventListFilterDto $filter = null): FiscalNfseSdkWebhookEventPageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function webhookEventTest(): FiscalNfseSdkWebhookTestResultDto
    {
        return $this->resolve(__FUNCTION__, [], static fn (): array => ['test' => [
            'webhook_id' => self::FAKE_WEBHOOK_ID,
            'http_status' => 200,
            'duration_ms' => 1,
            'succeeded' => true,
        ]]);
    }

    public function webhookEventRedeliver(string $publicId): FiscalNfseSdkWebhookEventResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => ['event' => [
            'public_id' => $publicId,
            'event_type' => 'nfse.authorized',
            'tp_amb' => '2',
            'occurred_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'payload' => [],
            'last_delivery' => ['attempt' => 2, 'status' => 'PENDING', 'http_status' => null, 'sent_at' => null],
        ]]);
    }

    public function webhookEventVerify(FiscalNfseSdkWebhookEventVerifyDto $input): FiscalNfseSdkWebhookEventVerifyResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static function () use ($input): array {
            $payload = json_decode($input->body, true);
            $payload = is_array($payload) ? $payload : [];

            return [
                'id' => (string) ($payload['id'] ?? ($input->webhook_id !== '' ? $input->webhook_id : self::FAKE_WEBHOOK_ID)),
                'type' => (string) ($payload['type'] ?? 'webhook.test'),
                'created_at' => (string) ($payload['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z')),
                'tp_amb' => (string) ($payload['tp_amb'] ?? '2'),
                'data' => is_array($payload['data'] ?? null) ? $payload['data'] : [],
            ];
        });
    }

    // ------------------------------------------------------------------
    // Internos
    // ------------------------------------------------------------------

    /**
     * @template T of FiscalNfseSdkResultDto
     *
     * @param  array<int, mixed>  $args
     * @param  Closure(): array<string, mixed>  $default
     * @return T
     */
    private function resolve(string $method, array $args, Closure $default): FiscalNfseSdkResultDto
    {
        $this->calls[] = ['method' => $method, 'args' => $args, 'actor' => $this->actor];

        /** @var class-string<T> $class */
        $class = $this->returnClass($method);

        // Como o client real: DTO inválido volta FNS-3001 sem consultar a fila — um teste não
        // pode passar no fake com um dado que a produção recusaria.
        $errors = [];
        foreach ($args as $arg) {
            if ($arg instanceof FiscalNfseSdkInputDto) {
                $errors += $arg->validationErrors();
            }
        }
        if ($errors !== []) {
            return $class::validationFailure($errors);
        }

        $response = $this->next($method) ?? $default;

        if ($response instanceof Closure) {
            $response = $response === $default ? $default() : $response(...$args);
        }

        if ($response instanceof FiscalNfseSdkResultDto) {
            return $response;
        }

        $failed = (bool) ($response['has_error'] ?? false);
        $response['http_status'] ??= $failed ? 0 : FiscalNfseSdkFakeResponses::SUCCESS_STATUS[$method];

        return $class::from($response);
    }

    /**
     * @return FiscalNfseSdkResultDto|array<string, mixed>|Closure|null
     */
    private function next(string $method): FiscalNfseSdkResultDto|array|Closure|null
    {
        if (! isset($this->queue[$method]) || $this->queue[$method] === []) {
            return null;
        }

        return count($this->queue[$method]) > 1 ? array_shift($this->queue[$method]) : $this->queue[$method][0];
    }

    /**
     * @return class-string<FiscalNfseSdkResultDto>
     */
    private function returnClass(string $method): string
    {
        return FiscalNfseSdkFakeResponses::RETURN_DTO[$method]
            ?? throw new InvalidArgumentException(sprintf('FiscalNfseSdkClientFake: operação desconhecida "%s".', $method));
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyPage(): array
    {
        return ['items' => [], 'has_next_page' => false, 'next_page' => ''];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function issuer(array $values): array
    {
        return [
            'public_id' => self::FAKE_ISSUER_ID,
            'cnpj_cpf' => '12345678000195',
            'x_nome' => 'EMITENTE FAKE LTDA',
            'c_mun' => '3550308',
            'op_simp_nac' => '1',
            'reg_esp_trib' => '0',
            'provider' => 'nacional',
            'is_active' => true,
            'issuer_series' => [],
            'issuer_certificates' => [],
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ...$values,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function certificate(int $id): array
    {
        return [
            'id' => $id,
            'certificate_type' => 'A1',
            'subject' => 'CN=EMITENTE FAKE LTDA:12345678000195',
            'cnpj_cpf' => '12345678000195',
            'serial_number' => '00',
            'thumbprint_sha1' => str_repeat('0', 40),
            'valid_from' => gmdate('Y-m-d\TH:i:s\Z'),
            'valid_until' => gmdate('Y-m-d\TH:i:s\Z', time() + 365 * 86400),
            'status' => 'ACTIVE',
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ];
    }

    /**
     * Nota plausível: os valores informados por cima dos fixos. Do corpo da emissão só entram os
     * campos simples que a nota também tem (as listas e os grupos da entrada não são copiados).
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function nfse(array $values): array
    {
        $publicId = (string) ($values['public_id'] ?? self::FAKE_NFSE_ID);
        $values = array_filter(
            $values,
            static fn (mixed $value, string $key): bool => ! is_array($value) && property_exists(FiscalNfseSdkNfseViewDto::class, $key),
            ARRAY_FILTER_USE_BOTH,
        );

        return [
            'issuer_id' => self::FAKE_ISSUER_ID,
            'reference' => 'fake-reference',
            'provider' => 'nacional',
            'tp_amb' => '2',
            'serie' => 1,
            'n_dps' => 1,
            'dps_id' => self::FAKE_DPS_ID,
            'ch_nfse' => self::FAKE_CH_NFSE,
            'n_nfse' => 1,
            'dh_emi' => gmdate('Y-m-d\TH:i:s\Z'),
            'd_compet' => gmdate('Y-m-d'),
            'links' => [
                'self' => '/api/fiscal/nfses/'.$publicId,
                'xml' => '/api/fiscal/nfses/'.$publicId.'/xml',
                'danfse' => '/api/fiscal/nfses/'.$publicId.'/danfse',
                'events' => '/api/fiscal/nfses/'.$publicId.'/events',
                'timeline' => '/api/fiscal/nfses/'.$publicId.'/timeline',
            ],
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ...$values,
            'public_id' => $publicId,
        ];
    }
}
