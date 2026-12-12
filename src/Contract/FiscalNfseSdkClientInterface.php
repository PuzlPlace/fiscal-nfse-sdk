<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Contract;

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

/**
 * Contrato público do SDK do Fiscal-nfse, congelado por semver.
 *
 * Nenhum método lança exceção por falha do Fiscal-nfse ou da rede: validação, regra de negócio,
 * provedor indisponível ou timeout chegam no DTO de retorno, em `has_error`. A única exceção é
 * `FiscalNfseSdkConfigurationException`, para configuração ausente (erro de integração, não de
 * execução).
 *
 * Toda operação que fala com o provedor da NFS-e (emitir, substituir, cancelar, sync) é
 * ASSÍNCRONA na API: o retorno é o pedido aceito (202), e o desfecho chega por webhook
 * (`webhookEventVerify()`) ou consultando o recurso de novo.
 *
 * `public_id` é sempre o ULID que a API devolveu. O id numérico nunca aparece.
 */
interface FiscalNfseSdkClientInterface
{
    /**
     * URL e token estão preenchidos? Não faz HTTP nem lança exceção.
     */
    public function isConfigured(): bool;

    /**
     * Cópia do client que identifica quem pediu cada operação, para a linha do tempo da nota:
     * `X-Actor-Id` (até 100 caracteres) e `X-Actor-Name` (até 150, em base64url do UTF-8, sem
     * `=`). Vazio ou `null` omite o header; sem ator, a API registra "sistema".
     *
     * Não altera a instância original (singleton no Octane): use a cópia devolvida.
     */
    public function withActor(?string $id, ?string $name): static;

    // ------------------------------------------------------------------
    // Emitentes
    // ------------------------------------------------------------------

    /**
     * Cria o emitente (201) ou atualiza o já cadastrado com o mesmo CNPJ/CPF (200). O SDK
     * decide. Na atualização, só o informado muda. Séries são casadas por `tp_amb` + `serie`.
     */
    public function issuerUpsert(FiscalNfseSdkIssuerUpsertDto $input): FiscalNfseSdkIssuerResultDto;

    /** Lista os emitentes (por razão social). */
    public function issuerList(?FiscalNfseSdkIssuerListFilterDto $filter = null): FiscalNfseSdkIssuerPageResultDto;

    /** Emitente com séries e metadados dos certificados. */
    public function issuerFind(string $publicId): FiscalNfseSdkIssuerResultDto;

    /** Exclui um emitente sem nota (204). Com nota, 406. */
    public function issuerDelete(string $publicId): FiscalNfseSdkResultDto;

    /**
     * Garante que o certificado A1 informado é o ativo: se já é, 200 sem reenviar. Senão envia,
     * e o anterior vira `REPLACED` (201).
     */
    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfseSdkIssuerCertificateUpsertDto $input): FiscalNfseSdkIssuerCertificateResultDto;

    /** Metadados de um certificado do emitente. */
    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfseSdkIssuerCertificateResultDto;

    // ------------------------------------------------------------------
    // NFS-e
    // ------------------------------------------------------------------

    /** Emite (assíncrono, idempotente pela `reference`): 201 aceita, 200 repetição (a nota no estado atual). */
    public function nfseCreate(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkNfseResultDto;

    /** Lista as notas, da mais nova para a mais antiga, paginadas por cursor. */
    public function nfseList(?FiscalNfseSdkNfseListFilterDto $filter = null): FiscalNfseSdkNfsePageResultDto;

    /** Uma nota. Itens e eventos só vêm quando pedidos em `$include`. */
    public function nfseFind(string $publicId, FiscalNfseSdkNfseIncludeEnum ...$include): FiscalNfseSdkNfseResultDto;

    /** XML guardado, byte a byte: a NFS-e gerada ou, sem ela, a última DPS assinada. */
    public function nfseXml(string $publicId): FiscalNfseSdkFileResultDto;

    /** DANFSe em PDF, com a marca de cancelada ou substituída quando for o caso. */
    public function nfseDanfse(string $publicId): FiscalNfseSdkFileResultDto;

    /** DANFSe de pré-visualização (PDF, sem valor fiscal) do mesmo corpo do `nfseCreate()`. Nada é gravado. */
    public function nfsePreview(FiscalNfseSdkNfseCreateDto $input): FiscalNfseSdkFileResultDto;

    /** Pede à API que retome ou confira a nota no provedor agora (202). Não chame em laço. */
    public function nfseSync(string $publicId): FiscalNfseSdkNfseResultDto;

    /** Pede o cancelamento (evento 101101, assíncrono). Devolve o evento: 202 em andamento, 200 desfecho conhecido. */
    public function nfseCancel(string $publicId, FiscalNfseSdkNfseCancelDto $input): FiscalNfseSdkNfseEventResultDto;

    /** Emite a nota que substitui `$publicId` (assíncrono, idempotente pela `reference` da nova). Devolve a NOVA nota. */
    public function nfseSubstitute(string $publicId, FiscalNfseSdkNfseSubstituteDto $input): FiscalNfseSdkNfseResultDto;

    /** Desiste de uma nota `PENDING`/`REJECTED` (200). O número da DPS fica sem uso. */
    public function nfseDiscard(string $publicId): FiscalNfseSdkNfseResultDto;

    /** Eventos da nota (cancelamento, substituição, ofícios do município), com estado e retorno do provedor. */
    public function nfseEventList(string $nfsePublicId): FiscalNfseSdkNfseEventListResultDto;

    /** XML do evento: o registrado ou, sem ele, o pedido assinado. */
    public function nfseEventXml(string $nfsePublicId, string $eventPublicId): FiscalNfseSdkFileResultDto;

    /**
     * Linha do tempo da nota: mudanças de estado, decisões, quem pediu (`withActor()`) e as
     * trocas de XML com o provedor (`kind = exchange`).
     */
    public function nfseTimeline(string $publicId): FiscalNfseSdkNfseTimelineResultDto;

    /** XML de um passo da linha do tempo (`xml_log_id`), byte a byte. */
    public function nfseTimelineXml(string $publicId, int $xmlLogId): FiscalNfseSdkFileResultDto;

    // ------------------------------------------------------------------
    // Tabelas de referência (dados da lei e do município)
    // ------------------------------------------------------------------

    /** Versão de cada tabela de referência. Muda a cada alteração da tabela. */
    public function taxReferenceVersions(): FiscalNfseSdkTaxReferenceVersionsResultDto;

    /** IBS/CBS (alíquotas e `cClassTrib`) e dados do serviço (`cTribNac`, NBS) para até 500 itens numa chamada. */
    public function taxReferenceResolve(FiscalNfseSdkTaxReferenceResolveDto $input): FiscalNfseSdkTaxReferenceResolveResultDto;

    /** Linhas de uma tabela de referência (`ibs-cbs-rates`, `nfse-services`...). */
    public function taxReferenceList(FiscalNfseSdkTaxReferenceDatasetEnum|string $dataset, ?FiscalNfseSdkTaxReferenceListFilterDto $filter = null): FiscalNfseSdkTaxReferencePageResultDto;

    /** Convênio do município com o Emissor Nacional (com cache na API). */
    public function taxReferenceMunicipalAgreement(FiscalNfseSdkTaxReferenceMunicipalAgreementFindDto $input): FiscalNfseSdkTaxReferenceMunicipalAgreementResultDto;

    /** Parametrização do município para um serviço numa competência: alíquota do ISS e benefícios. */
    public function taxReferenceMunicipalParameter(FiscalNfseSdkTaxReferenceMunicipalParameterFindDto $input): FiscalNfseSdkTaxReferenceMunicipalParameterResultDto;

    // ------------------------------------------------------------------
    // Webhooks
    // ------------------------------------------------------------------

    /** Outbox de webhooks com a última tentativa de entrega de cada evento. */
    public function webhookEventList(?FiscalNfseSdkWebhookEventListFilterDto $filter = null): FiscalNfseSdkWebhookEventPageResultDto;

    /** Faz a API mandar agora um `webhook.test` assinado ao seu endpoint. */
    public function webhookEventTest(): FiscalNfseSdkWebhookTestResultDto;

    /** Reenvia um evento (mesmo `webhook-id` e corpo), 202. */
    public function webhookEventRedeliver(string $publicId): FiscalNfseSdkWebhookEventResultDto;

    /**
     * Verifica a assinatura de um webhook recebido e devolve o evento. Local, sem HTTP.
     *
     * Exige `webhook_secret` configurado (senão `FiscalNfseSdkConfigurationException`).
     */
    public function webhookEventVerify(FiscalNfseSdkWebhookEventVerifyDto $input): FiscalNfseSdkWebhookEventVerifyResultDto;
}
