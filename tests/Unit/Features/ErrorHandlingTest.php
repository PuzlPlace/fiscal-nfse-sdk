<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Features;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkErrorCodeEnum;
use Puzl\FiscalNfseSdk\Exception\FiscalNfseSdkConfigurationException;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseIncludeEnum;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;

final class ErrorHandlingTest extends FiscalNfseSdkTestCase
{
    public function test_validation_error_from_the_api(): void
    {
        $this->recorder->respondError(422, 'FNS-3001', 'Dados invalidos.', [
            'nfse_items.0.unit_price' => ['O campo unit price e invalido.'],
            'issuer_id' => ['Emitente inexistente.'],
        ]);

        $result = $this->makeClient()->nfseCreate(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        self::assertTrue($result->has_error);
        self::assertNull($result->nfse);
        self::assertSame(FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertTrue($result->isValidationError());
        self::assertSame('Dados invalidos.', $result->error_message);
        self::assertSame(['O campo unit price e invalido.'], $result->errors['nfse_items.0.unit_price']);
        self::assertSame('O campo unit price e invalido.', $result->firstFieldError());
        self::assertFalse($result->isRetryable());
    }

    public function test_conflict_in_progress_is_retryable(): void
    {
        $this->recorder->respondError(409, 'FNS-2001', 'Ja existe uma NFS-e em processamento para esta reference.');

        $result = $this->makeClient()->nfseCreate(FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create')));

        self::assertSame(FiscalNfseSdkErrorCodeEnum::REFERENCE_IN_PROGRESS, $result->getErrorCode());
        self::assertTrue($result->isRetryable());
        self::assertSame([], $result->errors);
    }

    public function test_not_found_and_rate_limit(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');
        $this->recorder->respondError(429, 'FNS-1006', 'Limite de requisicoes excedido.');
        $client = $this->makeClient();

        $notFound = $client->nfseFind(self::NFSE_ID);
        $limited = $client->nfseFind(self::NFSE_ID);

        self::assertTrue($notFound->isNotFound());
        self::assertTrue($limited->isRateLimited());
        self::assertTrue($limited->isRetryable());
    }

    public function test_unknown_code_is_kept_raw(): void
    {
        $this->recorder->respondError(409, 'FNS-7777', 'Codigo novo.');

        $result = $this->makeClient()->nfseSync(self::NFSE_ID);

        self::assertTrue($result->has_error);
        self::assertSame('FNS-7777', $result->error_code);
        self::assertNull($result->getErrorCode());
    }

    public function test_connection_failure_becomes_a_result(): void
    {
        $this->recorder->respond(504, 'cURL error 7: Failed to connect', 'Connection timed out after 10 seconds');

        $result = $this->makeClient()->nfseFind(self::NFSE_ID);

        self::assertTrue($result->has_error);
        self::assertSame(FiscalNfseSdkErrorCodeEnum::CONNECTION_FAILED, $result->getErrorCode());
        self::assertTrue($result->isServiceUnavailable());
        self::assertTrue($result->isRetryable());
        self::assertStringContainsString('Failed to connect', $result->error_message);
    }

    public function test_proxy_error_page_keeps_status_text(): void
    {
        $this->recorder->respond(502, '<html>Bad Gateway</html>', 'Bad Gateway');

        $result = $this->makeClient()->nfseFind(self::NFSE_ID);

        self::assertSame('', $result->error_code);
        self::assertSame('Bad Gateway', $result->error_message);
        self::assertTrue($result->isServiceUnavailable());
        self::assertTrue($result->isRetryable());
    }

    public function test_empty_id_never_hits_the_collection_route(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');
        $client = $this->makeClient();

        self::assertTrue($client->nfseFind('')->isNotFound());
        self::assertTrue($client->issuerDelete('  ')->isNotFound());
        self::assertSame(self::BASE_URL.'/api/fiscal/nfses/-', $this->recorder->requests[0]->endpoint);
        self::assertSame(self::BASE_URL.'/api/configuration/issuers/-', $this->recorder->requests[1]->endpoint);
    }

    public function test_success_outside_the_contract_is_unexpected_response(): void
    {
        $this->recorder->respond(200, '<html>login do proxy</html>');

        $result = $this->makeClient()->nfseFind(self::NFSE_ID);

        self::assertTrue($result->has_error);
        self::assertSame(FiscalNfseSdkErrorCodeEnum::UNEXPECTED_RESPONSE, $result->getErrorCode());
    }

    public function test_success_with_data_of_wrong_shape_is_unexpected_response(): void
    {
        $this->recorder->respondData(200, ['public_id' => self::NFSE_ID, 'serie' => 'nao-e-numero']);

        $result = $this->makeClient()->nfseFind(self::NFSE_ID);

        self::assertSame(FiscalNfseSdkErrorCodeEnum::UNEXPECTED_RESPONSE, $result->getErrorCode());
        self::assertNull($result->nfse);
    }

    public function test_invalid_dto_never_reaches_the_network(): void
    {
        $dto = new FiscalNfseSdkNfseCancelDto();
        $dto->x_motivo = 'curta';

        $result = $this->makeClient()->nfseCancel(self::NFSE_ID, $dto);

        self::assertSame([], $this->recorder->requests);
        self::assertSame(FiscalNfseSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertSame(422, $result->http_status);
        self::assertArrayHasKey('x_motivo', $result->errors);
    }

    public function test_missing_configuration_throws_on_first_call_only(): void
    {
        $client = $this->makeClient(['token' => '']);

        self::assertFalse($client->isConfigured());

        $this->expectException(FiscalNfseSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFSE_API_TOKEN');

        $client->nfseFind(self::NFSE_ID);
    }

    public function test_each_call_gets_a_fresh_transport(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfse_view'));
        $this->recorder->respondData(200, $this->fixture('nfse_view'));
        $client = $this->makeClient();

        $client->nfseFind(self::NFSE_ID, FiscalNfseSdkNfseIncludeEnum::ITEMS);
        $client->nfseFind(self::NFSE_ID);

        self::assertSame([], $this->recorder->requests[1]->queries);
    }
}
