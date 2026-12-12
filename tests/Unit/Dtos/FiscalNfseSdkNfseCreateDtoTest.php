<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfsePartyRoleEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfseItemCreateDto;
use Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos\FiscalNfseSdkNfsePartyCreateDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;
use Puzl\PzDto\Exceptions\PzDtoValidationException;

final class FiscalNfseSdkNfseCreateDtoTest extends FiscalNfseSdkTestCase
{
    public function test_from_array_casts_enums_and_nested_dtos(): void
    {
        $dto = FiscalNfseSdkNfseCreateDto::from($this->fixture('nfse_create'));

        self::assertSame(FiscalNfseSdkTpAmbEnum::HOMOLOGATION, $dto->tp_amb);
        self::assertInstanceOf(FiscalNfseSdkNfsePartyCreateDto::class, $dto->nfse_parties[0]);
        self::assertSame(FiscalNfseSdkNfsePartyRoleEnum::TAKER, $dto->nfse_parties[0]->role);
        self::assertSame('TOMADOR DE SERVICOS LTDA', $dto->nfse_parties[0]->x_nome);
        self::assertInstanceOf(FiscalNfseSdkNfseItemCreateDto::class, $dto->nfse_items[0]);
        self::assertSame([], $dto->validationErrors());
    }

    public function test_payload_has_api_format(): void
    {
        $values = $this->fixture('nfse_create');
        $values['v_serv'] = 150;
        $values['nfse_items'][1]['quantity'] = 1.5;

        $payload = FiscalNfseSdkNfseCreateDto::from($values)->toPayload();

        self::assertSame('2', $payload['tp_amb']);
        self::assertSame(1, $payload['serie']);
        self::assertSame('150', $payload['v_serv']);
        self::assertSame('1.5', $payload['nfse_items'][1]['quantity']);
        self::assertSame('TAKER', $payload['nfse_parties'][0]['role']);
        // Nulos e listas vazias não viajam.
        self::assertArrayNotHasKey('n_dps', $payload);
        self::assertArrayNotHasKey('nfse_order_items', $payload);
        self::assertArrayNotHasKey('cpf', $payload['nfse_parties'][0]);
    }

    public function test_from_reports_nested_errors_with_dot_paths(): void
    {
        $values = $this->fixture('nfse_create');
        $values['reference'] = 'tem espaço';
        $values['c_trib_nac'] = '0101';
        $values['nfse_items'][0]['unit_price'] = '12,50';
        $values['nfse_parties'][0]['cep'] = '800100';

        try {
            FiscalNfseSdkNfseCreateDto::from($values);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            $errors = $exception->errors();

            self::assertArrayHasKey('reference', $errors);
            self::assertArrayHasKey('c_trib_nac', $errors);
            self::assertArrayHasKey('nfse_items.0.unit_price', $errors);
            self::assertArrayHasKey('nfse_parties.0.cep', $errors);
        }
    }

    public function test_unknown_enum_value_is_rejected(): void
    {
        $values = $this->fixture('nfse_create');
        $values['nfse_parties'][0]['role'] = 'BOSS';

        try {
            FiscalNfseSdkNfseCreateDto::from($values);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            self::assertArrayHasKey('nfse_parties.0.role', $exception->errors());
        }
    }

    public function test_validation_errors_cover_dto_built_by_hand(): void
    {
        $item = new FiscalNfseSdkNfseItemCreateDto();
        $item->description = 'Consultoria';
        $item->quantity = 1;
        $item->unit_price = 1.23456;

        $dto = new FiscalNfseSdkNfseCreateDto();
        $dto->issuer_id = self::ISSUER_ID;
        $dto->nfse_items = [$item];

        $errors = $dto->validationErrors();

        self::assertArrayHasKey('reference', $errors);
        self::assertArrayHasKey('tp_amb', $errors);
        self::assertArrayHasKey('x_desc_serv', $errors);
        self::assertArrayHasKey('nfse_items.0.unit_price', $errors);
        self::assertArrayNotHasKey('nfse_items.0.quantity', $errors);
    }
}
