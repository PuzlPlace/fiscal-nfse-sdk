<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Dtos;

use Puzl\PzDto\Exceptions\PzDtoValidationException;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCancelReasonEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfseSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerCustomSearchDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerListFilterDto;
use Puzl\FiscalNfseSdk\Features\IssuerList\Dtos\FiscalNfseSdkIssuerOrderByDto;
use Puzl\FiscalNfseSdk\Features\IssuerUpsert\Dtos\FiscalNfseSdkIssuerUpsertDto;
use Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos\FiscalNfseSdkNfseCancelDto;
use Puzl\FiscalNfseSdk\Features\NfseList\Dtos\FiscalNfseSdkNfseListFilterDto;
use Puzl\FiscalNfseSdk\Features\WebhookEventVerify\Dtos\FiscalNfseSdkWebhookEventVerifyDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;

final class FiscalNfseSdkInputDtosTest extends FiscalNfseSdkTestCase
{
    /**
     * @return array<string, mixed>
     */
    public static function issuer(): array
    {
        return [
            'cnpj_cpf' => '11222333000181',
            'x_nome' => 'EMITENTE LTDA',
            'im' => '12345',
            'x_lgr' => 'Rua A',
            'nro' => '10',
            'x_bairro' => 'Centro',
            'c_mun' => '4106902',
            'cep' => '80010000',
            'op_simp_nac' => '1',
            'reg_esp_trib' => '0',
            'provider' => 'nacional',
        ];
    }


    public function test_issuer_rejects_invalid_document_and_municipality(): void
    {
        try {
            FiscalNfseSdkIssuerUpsertDto::from([...self::issuer(), 'cnpj_cpf' => '11.222.333/0001-81', 'c_mun' => '41069']);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            self::assertArrayHasKey('cnpj_cpf', $exception->errors());
            self::assertArrayHasKey('c_mun', $exception->errors());
        }
    }

    public function test_issuer_simples_regime_follows_op_simp_nac(): void
    {
        $meEpp = FiscalNfseSdkIssuerUpsertDto::from([...self::issuer(), 'op_simp_nac' => '3', 'reg_ap_trib_sn' => '1']);
        self::assertSame([], $meEpp->validationErrors());

        foreach ([[...self::issuer(), 'op_simp_nac' => '3'], [...self::issuer(), 'reg_ap_trib_sn' => '1']] as $values) {
            try {
                FiscalNfseSdkIssuerUpsertDto::from($values);
                self::fail('Deveria ter recusado.');
            } catch (PzDtoValidationException $exception) {
                self::assertArrayHasKey('reg_ap_trib_sn', $exception->errors());
            }
        }
    }


    public function test_issuer_list_filter_serializes_nested_query(): void
    {
        $filter = FiscalNfseSdkIssuerListFilterDto::from([
            'limit' => 50,
            'order_by' => [FiscalNfseSdkIssuerOrderByDto::make('issuers.x_nome', true)],
            'custom_search' => FiscalNfseSdkIssuerCustomSearchDto::make('12.345'),
        ]);

        self::assertSame([
            'limit' => 50,
            'order_by' => [['column' => 'issuers.x_nome', 'is_desc' => true]],
            'custom_search' => ['columns' => ['issuers.x_nome', 'issuers.cnpj_cpf'], 'values' => ['12.345']],
        ], $filter->toPayload());
    }

    public function test_issuer_order_by_only_accepts_allowed_columns(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfseSdkIssuerOrderByDto::make('issuers.password');
    }

    public function test_nfse_list_filter_accepts_status_list(): void
    {
        $filter = FiscalNfseSdkNfseListFilterDto::from(['status' => ['AUTHORIZED', FiscalNfseSdkNfseStatusEnum::CANCELED], 'serie' => 0]);

        self::assertSame(['status' => ['AUTHORIZED', 'CANCELED'], 'serie' => 0], $filter->toPayload());
    }

    public function test_cancel_justification_is_validated_on_make(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfseSdkNfseCancelDto::make(FiscalNfseSdkNfseCancelReasonEnum::OTHER, 'curta');
    }

    public function test_certificate_is_masked_in_to_array_but_not_in_payload(): void
    {
        $dto = FiscalNfseSdkIssuerCertificateUpsertDto::fromContent('pfx-bytes', 'senha-secreta');

        self::assertSame('********', $dto->toArray()['password']);
        self::assertStringNotContainsString('senha-secreta', $dto->toJson());
        self::assertSame(['pfx_base64' => base64_encode('pfx-bytes'), 'password' => 'senha-secreta'], $dto->toPayload());
    }

    public function test_certificate_from_missing_file_fails_loudly(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        FiscalNfseSdkIssuerCertificateUpsertDto::fromFile('/caminho/que/nao/existe.pfx', 'x');
    }

    public function test_webhook_verify_dto_reads_any_header_shape(): void
    {
        $dto = FiscalNfseSdkWebhookEventVerifyDto::fromHeaders('{}', [
            'Webhook-Id' => ['01ABC'],
            'webhook-timestamp' => '1700000000',
            'WEBHOOK-SIGNATURE' => ['v1,xyz'],
        ]);

        self::assertSame('01ABC', $dto->webhook_id);
        self::assertSame('1700000000', $dto->webhook_timestamp);
        self::assertSame('v1,xyz', $dto->webhook_signature);
        self::assertSame('********', $dto->toArray()['webhook_signature']);
    }
}
