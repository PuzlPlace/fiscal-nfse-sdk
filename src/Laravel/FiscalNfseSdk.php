<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Laravel;

use Illuminate\Support\Facades\Facade;
use Puzl\FiscalNfseSdk\Contract\FiscalNfseSdkClientInterface;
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
use Puzl\FiscalNfseSdk\Testing\FiscalNfseSdkClientFake;

/**
 * Facade do SDK.
 *
 * @method static bool isConfigured()
 * @method static FiscalNfseSdkClientInterface withActor(?string $id, ?string $name)
 * @method static FiscalNfseSdkIssuerResultDto issuerUpsert(FiscalNfseSdkIssuerUpsertDto $input)
 * @method static FiscalNfseSdkIssuerPageResultDto issuerList(?FiscalNfseSdkIssuerListFilterDto $filter = null)
 * @method static FiscalNfseSdkIssuerResultDto issuerFind(string $publicId)
 * @method static FiscalNfseSdkResultDto issuerDelete(string $publicId)
 * @method static FiscalNfseSdkIssuerCertificateResultDto issuerCertificateUpsert(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input)
 * @method static FiscalNfseSdkIssuerCertificateResultDto issuerCertificateFind(string $issuerPublicId, int $certificateId)
 * @method static FiscalNfseSdkNfseResultDto nfseCreate(FiscalNfseSdkNfseCreateDto $input)
 * @method static FiscalNfseSdkNfsePageResultDto nfseList(?FiscalNfseSdkNfseListFilterDto $filter = null)
 * @method static FiscalNfseSdkNfseResultDto nfseFind(string $publicId, FiscalNfseSdkNfseIncludeEnum ...$include)
 * @method static FiscalNfseSdkFileResultDto nfseXml(string $publicId)
 * @method static FiscalNfseSdkFileResultDto nfseDanfse(string $publicId)
 * @method static FiscalNfseSdkFileResultDto nfsePreview(FiscalNfseSdkNfseCreateDto $input)
 * @method static FiscalNfseSdkNfseResultDto nfseSync(string $publicId)
 * @method static FiscalNfseSdkNfseEventResultDto nfseCancel(string $publicId, FiscalNfseSdkNfseCancelDto $input)
 * @method static FiscalNfseSdkNfseResultDto nfseSubstitute(string $publicId, FiscalNfseSdkNfseSubstituteDto $input)
 * @method static FiscalNfseSdkNfseResultDto nfseDiscard(string $publicId)
 * @method static FiscalNfseSdkNfseEventListResultDto nfseEventList(string $nfsePublicId)
 * @method static FiscalNfseSdkFileResultDto nfseEventXml(string $nfsePublicId, string $eventPublicId)
 * @method static FiscalNfseSdkNfseTimelineResultDto nfseTimeline(string $publicId)
 * @method static FiscalNfseSdkFileResultDto nfseTimelineXml(string $publicId, int $xmlLogId)
 * @method static FiscalNfseSdkTaxReferenceVersionsResultDto taxReferenceVersions()
 * @method static FiscalNfseSdkTaxReferenceResolveResultDto taxReferenceResolve(FiscalNfseSdkTaxReferenceResolveDto $input)
 * @method static FiscalNfseSdkTaxReferencePageResultDto taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum|string $dataset, ?FiscalNfseSdkTaxReferenceListFilterDto $filter = null)
 * @method static FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto taxReferenceMunicipalAgreement(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto $input)
 * @method static FiscalNfseSdkTaxReferenceMunicipalParameterResultDto taxReferenceMunicipalParameter(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto $input)
 * @method static FiscalNfseSdkWebhookEventPageResultDto webhookEventList(?FiscalNfseSdkWebhookEventListFilterDto $filter = null)
 * @method static FiscalNfseSdkWebhookTestResultDto webhookEventTest()
 * @method static FiscalNfseSdkWebhookEventResultDto webhookEventRedeliver(string $publicId)
 * @method static FiscalNfseSdkWebhookEventVerifyResultDto webhookEventVerify(FiscalNfseSdkWebhookEventVerifyDto $input)
 *
 * @see FiscalNfseSdkClientInterface
 */
final class FiscalNfseSdk extends Facade
{
    /**
     * Troca o SDK inteiro por uma implementação em memória, no espírito do `Http::fake()`.
     * Nenhuma requisição sai, e o teste do produto não precisa conhecer o payload da API.
     */
    public static function fake(): FiscalNfseSdkClientFake
    {
        $fake = new FiscalNfseSdkClientFake();

        static::swap($fake);

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return FiscalNfseSdkClientInterface::class;
    }
}
