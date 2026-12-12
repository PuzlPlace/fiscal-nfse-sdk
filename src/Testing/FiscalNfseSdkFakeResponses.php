<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Testing;

use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerPageResultDto;
use Puzl\FiscalNfseSdk\Features\NfseEventList\Dtos\FiscalNfseSdkNfseEventListResultDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfsePageResultDto;
use Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos\FiscalNfseSdkNfseTimelineResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkFileResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerCertificateResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkIssuerResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseEventResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkNfseResultDto;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceList\Dtos\FiscalNfseSdkTaxReferencePageResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalAgreement\Dtos\FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceMunicipalParameter\Dtos\FiscalNfseSdkTaxReferenceMunicipalParameterResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceResolve\Dtos\FiscalNfseSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfseSdk\Features\TaxReferenceVersions\Dtos\FiscalNfseSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventList\Dtos\FiscalNfseSdkWebhookEventPageResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfseSdkWebhookEventResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventTest\Dtos\FiscalNfseSdkWebhookTestResultDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyResultDto;

/**
 * Tabelas do `FiscalNfseSdkClientFake`: o DTO de retorno e o status de sucesso de cada
 * operação, espelhando a API.
 *
 * @internal
 */
final class FiscalNfseSdkFakeResponses
{
    /** Classe do DTO de retorno de cada operação programável. */
    public const RETURN_DTO = [
        'issuerUpsert' => FiscalNfseSdkIssuerResultDto::class,
        'issuerList' => FiscalNfseSdkIssuerPageResultDto::class,
        'issuerFind' => FiscalNfseSdkIssuerResultDto::class,
        'issuerDelete' => FiscalNfseSdkResultDto::class,
        'issuerCertificateUpsert' => FiscalNfseSdkIssuerCertificateResultDto::class,
        'issuerCertificateFind' => FiscalNfseSdkIssuerCertificateResultDto::class,
        'nfseCreate' => FiscalNfseSdkNfseResultDto::class,
        'nfseList' => FiscalNfseSdkNfsePageResultDto::class,
        'nfseFind' => FiscalNfseSdkNfseResultDto::class,
        'nfseXml' => FiscalNfseSdkFileResultDto::class,
        'nfseDanfse' => FiscalNfseSdkFileResultDto::class,
        'nfsePreview' => FiscalNfseSdkFileResultDto::class,
        'nfseSync' => FiscalNfseSdkNfseResultDto::class,
        'nfseCancel' => FiscalNfseSdkNfseEventResultDto::class,
        'nfseSubstitute' => FiscalNfseSdkNfseResultDto::class,
        'nfseDiscard' => FiscalNfseSdkNfseResultDto::class,
        'nfseEventList' => FiscalNfseSdkNfseEventListResultDto::class,
        'nfseEventXml' => FiscalNfseSdkFileResultDto::class,
        'nfseTimeline' => FiscalNfseSdkNfseTimelineResultDto::class,
        'nfseTimelineXml' => FiscalNfseSdkFileResultDto::class,
        'taxReferenceVersions' => FiscalNfseSdkTaxReferenceVersionsResultDto::class,
        'taxReferenceResolve' => FiscalNfseSdkTaxReferenceResolveResultDto::class,
        'taxReferenceList' => FiscalNfseSdkTaxReferencePageResultDto::class,
        'taxReferenceMunicipalAgreement' => FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto::class,
        'taxReferenceMunicipalParameter' => FiscalNfseSdkTaxReferenceMunicipalParameterResultDto::class,
        'webhookEventList' => FiscalNfseSdkWebhookEventPageResultDto::class,
        'webhookEventTest' => FiscalNfseSdkWebhookTestResultDto::class,
        'webhookEventRedeliver' => FiscalNfseSdkWebhookEventResultDto::class,
        'webhookEventVerify' => FiscalNfseSdkWebhookEventVerifyResultDto::class,
    ];

    /** Status HTTP do sucesso padrão de cada operação. */
    public const SUCCESS_STATUS = [
        'issuerUpsert' => 201,
        'issuerList' => 200,
        'issuerFind' => 200,
        'issuerDelete' => 204,
        'issuerCertificateUpsert' => 201,
        'issuerCertificateFind' => 200,
        'nfseCreate' => 201,
        'nfseList' => 200,
        'nfseFind' => 200,
        'nfseXml' => 200,
        'nfseDanfse' => 200,
        'nfsePreview' => 200,
        'nfseSync' => 202,
        'nfseCancel' => 202,
        'nfseSubstitute' => 201,
        'nfseDiscard' => 200,
        'nfseEventList' => 200,
        'nfseEventXml' => 200,
        'nfseTimeline' => 200,
        'nfseTimelineXml' => 200,
        'taxReferenceVersions' => 200,
        'taxReferenceResolve' => 200,
        'taxReferenceList' => 200,
        'taxReferenceMunicipalAgreement' => 200,
        'taxReferenceMunicipalParameter' => 200,
        'webhookEventList' => 200,
        'webhookEventTest' => 200,
        'webhookEventRedeliver' => 202,
        'webhookEventVerify' => 200,
    ];
}
