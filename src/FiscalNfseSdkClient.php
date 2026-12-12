<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk;

use Closure;
use Puzl\PzRequest\Contract\PzRequestInterface;
use Puzl\PzRequest\Factory\PzRequestFactory;
use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTaxReferenceDatasetEnum;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateFind\Gateways\FiscalNfseSdkIssuerCertificateFindGateway;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Services\FiscalNfseSdkIssuerCertificateUpsertService;
use Puzl\FiscalNfseSdk\Features\IssuerDelete\Gateways\FiscalNfseSdkIssuerDeleteGateway;
use Puzl\FiscalNfseSdk\Features\IssuerFind\Gateways\FiscalNfseSdkIssuerFindGateway;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerListFilterDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerPageResultDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Gateways\FiscalNfseSdkIssuerListGateway;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos\FiscalNfseSdkIssuerUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Services\FiscalNfseSdkIssuerUpsertService;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Gateways\FiscalNfseSdkNfseCancelGateway;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Gateways\FiscalNfseSdkNfseCreateGateway;
use Puzl\FiscalNfseSdk\Features\NfseDanfse\Gateways\FiscalNfseSdkNfseDanfseGateway;
use Puzl\FiscalNfseSdk\Features\NfseDiscard\Gateways\FiscalNfseSdkNfseDiscardGateway;
use Puzl\FiscalNfseSdk\Features\NfseEventList\Dtos\FiscalNfseSdkNfseEventListResultDto;
use Puzl\FiscalNfseSdk\Features\NfseEventList\Gateways\FiscalNfseSdkNfseEventListGateway;
use Puzl\FiscalNfseSdk\Features\NfseEventXml\Gateways\FiscalNfseSdkNfseEventXmlGateway;
use Puzl\FiscalNfseSdk\Features\NfseFind\Gateways\FiscalNfseSdkNfseFindGateway;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfseListFilterDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfsePageResultDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Gateways\FiscalNfseSdkNfseListGateway;
use Puzl\FiscalNfseSdk\Features\NfsePreview\Gateways\FiscalNfseSdkNfsePreviewGateway;
use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Dtos\FiscalNfseSdkNfseSubstituteDto;
use Puzl\FiscalNfseSdk\Features\NfseSubstitute\Gateways\FiscalNfseSdkNfseSubstituteGateway;
use Puzl\FiscalNfseSdk\Features\NfseSync\Gateways\FiscalNfseSdkNfseSyncGateway;
use Puzl\FiscalNfseSdk\Features\NfseTimelineXml\Gateways\FiscalNfseSdkNfseTimelineXmlGateway;
use Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos\FiscalNfseSdkNfseTimelineResultDto;
use Puzl\FiscalNfseSdk\Features\NfseTimeline\Gateways\FiscalNfseSdkNfseTimelineGateway;
use Puzl\FiscalNfseSdk\Features\NfseXml\Gateways\FiscalNfseSdkNfseXmlGateway;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseEventResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferencePageResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Gateways\FiscalNfseSdkTaxReferenceListGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Gateways\FiscalNfseSdkTaxReferenceMunicipalAgreementGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterFindDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Gateways\FiscalNfseSdkTaxReferenceMunicipalParameterGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Gateways\FiscalNfseSdkTaxReferenceResolveGateway;
use Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos\FiscalNfseSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Gateways\FiscalNfseSdkTaxReferenceVersionsGateway;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventListFilterDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventPageResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Gateways\FiscalNfseSdkWebhookEventListGateway;
use Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfseSdkWebhookEventResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Gateways\FiscalNfseSdkWebhookEventRedeliverGateway;
use Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos\FiscalNfseSdkWebhookTestResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventTest\Gateways\FiscalNfseSdkWebhookEventTestGateway;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Services\FiscalNfseSdkWebhookEventVerifyService;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkConfig;

/**
 * Implementação do SDK: cada método delega ao gateway (HTTP) ou serviço (local) da feature
 * correspondente.
 *
 * Sem estado entre chamadas: o transporte é criado de novo a cada requisição, para que nada
 * (header, corpo, query) vaze de uma chamada para a outra. O ator (`withActor()`) vive numa
 * cópia do client, nunca na instância compartilhada.
 */
final class FiscalNfseSdkClient implements FiscalNfseSdkClientInterface
{
    private const ACTOR_ID_MAX = 100;

    private const ACTOR_NAME_MAX = 150;

    /** @var Closure(): PzRequestInterface */
    private readonly Closure $baseRequestFactory;

    /** @var Closure(): PzRequestInterface */
    private Closure $requestFactory;

    /**
     * @param  (Closure(): PzRequestInterface)|null  $requestFactory  transporte novo por chamada; padrão: PzRequestFactory
     * @param  (Closure(): int)|null  $clock  relógio (epoch) da verificação de webhook; padrão: time()
     */
    public function __construct(
        private readonly FiscalNfseSdkConfig $config,
        ?Closure $requestFactory = null,
        private readonly ?Closure $clock = null,
    ) {
        $this->baseRequestFactory = $requestFactory
            ?? static fn (): PzRequestInterface => PzRequestFactory::make();
        $this->requestFactory = $this->baseRequestFactory;
    }

    public function withActor(?string $id, ?string $name): static
    {
        $headers = array_filter([
            'X-Actor-Id' => mb_substr(trim((string) preg_replace('/[\x00-\x1F\x7F]/', '', (string) $id)), 0, self::ACTOR_ID_MAX),
            'X-Actor-Name' => rtrim(strtr(base64_encode(mb_substr(trim((string) $name), 0, self::ACTOR_NAME_MAX)), '+/', '-_'), '='),
        ], static fn (string $value): bool => $value !== '');

        $base = $this->baseRequestFactory;
        $clone = clone $this;
        $clone->requestFactory = $headers === []
            ? $base
            : static fn (): PzRequestInterface => $base()->addHeaders($headers);

        return $clone;
    }

    public function isConfigured(): bool
    {
        return $this->config->isConfigured();
    }

    public function issuerUpsert(FiscalNfseSdkIssuerUpsertDto $input): FiscalNfseSdkIssuerResultDto
    {
        return (new FiscalNfseSdkIssuerUpsertService($this->config, $this->requestFactory))->execute($input);
    }

    public function issuerList(?FiscalNfseSdkIssuerListFilterDto $filter = null): FiscalNfseSdkIssuerPageResultDto
    {
        return (new FiscalNfseSdkIssuerListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfseSdkIssuerListFilterDto());
    }

    public function issuerFind(string $publicId): FiscalNfseSdkIssuerResultDto
    {
        return (new FiscalNfseSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function issuerDelete(string $publicId): FiscalNfseSdkResultDto
    {
        return (new FiscalNfseSdkIssuerDeleteGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input): FiscalNfseSdkIssuerCertificateResultDto
    {
        return (new FiscalNfseSdkIssuerCertificateUpsertService($this->config, $this->requestFactory))->execute($issuerPublicId, $input);
    }

    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfseSdkIssuerCertificateResultDto
    {
        return (new FiscalNfseSdkIssuerCertificateFindGateway($this->config, $this->requestFactory))->execute($issuerPublicId, $certificateId);
    }

    public function nfseCreate(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkNfseResultDto
    {
        return (new FiscalNfseSdkNfseCreateGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function nfseList(?FiscalNfseSdkNfseListFilterDto $filter = null): FiscalNfseSdkNfsePageResultDto
    {
        return (new FiscalNfseSdkNfseListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfseSdkNfseListFilterDto());
    }

    public function nfseFind(string $publicId, FiscalNfseSdkNfseIncludeEnum ...$include): FiscalNfseSdkNfseResultDto
    {
        return (new FiscalNfseSdkNfseFindGateway($this->config, $this->requestFactory))->execute($publicId, ...$include);
    }

    public function nfseXml(string $publicId): FiscalNfseSdkFileResultDto
    {
        return (new FiscalNfseSdkNfseXmlGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfseDanfse(string $publicId): FiscalNfseSdkFileResultDto
    {
        return (new FiscalNfseSdkNfseDanfseGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfsePreview(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkFileResultDto
    {
        return (new FiscalNfseSdkNfsePreviewGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function nfseSync(string $publicId): FiscalNfseSdkNfseResultDto
    {
        return (new FiscalNfseSdkNfseSyncGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfseCancel(string $publicId, FiscalNfseSdkNfseCancelDto $input): FiscalNfseSdkNfseEventResultDto
    {
        return (new FiscalNfseSdkNfseCancelGateway($this->config, $this->requestFactory))->execute($publicId, $input);
    }

    public function nfseSubstitute(string $publicId, FiscalNfseSdkNfseSubstituteDto $input): FiscalNfseSdkNfseResultDto
    {
        return (new FiscalNfseSdkNfseSubstituteGateway($this->config, $this->requestFactory))->execute($publicId, $input);
    }

    public function nfseDiscard(string $publicId): FiscalNfseSdkNfseResultDto
    {
        return (new FiscalNfseSdkNfseDiscardGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfseEventList(string $nfsePublicId): FiscalNfseSdkNfseEventListResultDto
    {
        return (new FiscalNfseSdkNfseEventListGateway($this->config, $this->requestFactory))->execute($nfsePublicId);
    }

    public function nfseEventXml(string $nfsePublicId, string $eventPublicId): FiscalNfseSdkFileResultDto
    {
        return (new FiscalNfseSdkNfseEventXmlGateway($this->config, $this->requestFactory))->execute($nfsePublicId, $eventPublicId);
    }

    public function nfseTimeline(string $publicId): FiscalNfseSdkNfseTimelineResultDto
    {
        return (new FiscalNfseSdkNfseTimelineGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfseTimelineXml(string $publicId, int $xmlLogId): FiscalNfseSdkFileResultDto
    {
        return (new FiscalNfseSdkNfseTimelineXmlGateway($this->config, $this->requestFactory))->execute($publicId, $xmlLogId);
    }

    public function taxReferenceVersions(): FiscalNfseSdkTaxReferenceVersionsResultDto
    {
        return (new FiscalNfseSdkTaxReferenceVersionsGateway($this->config, $this->requestFactory))->execute();
    }

    public function taxReferenceResolve(FiscalNfseSdkTaxReferenceResolveDto $input): FiscalNfseSdkTaxReferenceResolveResultDto
    {
        return (new FiscalNfseSdkTaxReferenceResolveGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum|string $dataset, ?FiscalNfseSdkTaxReferenceListFilterDto $filter = null): FiscalNfseSdkTaxReferencePageResultDto
    {
        return (new FiscalNfseSdkTaxReferenceListGateway($this->config, $this->requestFactory))->execute($dataset, $filter ?? new FiscalNfseSdkTaxReferenceListFilterDto());
    }

    public function taxReferenceMunicipalAgreement(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto $input): FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto
    {
        return (new FiscalNfseSdkTaxReferenceMunicipalAgreementGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function taxReferenceMunicipalParameter(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto $input): FiscalNfseSdkTaxReferenceMunicipalParameterResultDto
    {
        return (new FiscalNfseSdkTaxReferenceMunicipalParameterGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function webhookEventList(?FiscalNfseSdkWebhookEventListFilterDto $filter = null): FiscalNfseSdkWebhookEventPageResultDto
    {
        return (new FiscalNfseSdkWebhookEventListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfseSdkWebhookEventListFilterDto());
    }

    public function webhookEventTest(): FiscalNfseSdkWebhookTestResultDto
    {
        return (new FiscalNfseSdkWebhookEventTestGateway($this->config, $this->requestFactory))->execute();
    }

    public function webhookEventRedeliver(string $publicId): FiscalNfseSdkWebhookEventResultDto
    {
        return (new FiscalNfseSdkWebhookEventRedeliverGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function webhookEventVerify(FiscalNfseSdkWebhookEventVerifyDto $input): FiscalNfseSdkWebhookEventVerifyResultDto
    {
        return (new FiscalNfseSdkWebhookEventVerifyService($this->config, $this->clock))->execute($input);
    }
}
