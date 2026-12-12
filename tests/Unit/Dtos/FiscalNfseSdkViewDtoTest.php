<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventTypeEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfsePartyRoleEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse\FiscalNfseSdkNfseViewDto;
use Puzl\FiscalNfseSdk\Tests\FiscalNfseSdkTestCase;

final class FiscalNfseSdkViewDtoTest extends FiscalNfseSdkTestCase
{
    public function test_full_nfse_response_is_parsed(): void
    {
        $values = $this->fixture('nfse_view');
        $values['nfse_events'] = [[
            'public_id' => self::EVENT_ID, 'tp_evento' => '101101', 'n_seq_evento' => 1, 'origin' => 'API',
            'status' => 'REGISTERED', 'created_at' => '2026-10-01T12:00:00Z',
        ]];

        $nfse = FiscalNfseSdkNfseViewDto::from($values);

        self::assertSame(self::NFSE_ID, $nfse->public_id);
        self::assertSame(FiscalNfseSdkNfseStatusEnum::AUTHORIZED, $nfse->statusEnum());
        self::assertSame(FiscalNfseSdkTpAmbEnum::HOMOLOGATION, $nfse->tpAmbEnum());
        self::assertSame(FiscalNfseSdkNfseProviderEnum::NACIONAL, $nfse->providerEnum());
        self::assertSame(FiscalNfseSdkNfsePartyRoleEnum::TAKER, $nfse->nfse_parties[0]->roleEnum());
        self::assertSame('150.00', $nfse->v_serv);
        self::assertSame(123, $nfse->n_nfse);
        self::assertSame('100', $nfse->provider_result?->code);
        self::assertSame('25.00', $nfse->nfse_items[1]->total);
        self::assertSame(FiscalNfseSdkNfseEventTypeEnum::CANCELLATION, $nfse->nfse_events[0]->tpEventoEnum());
        self::assertSame('/api/fiscal/nfses/'.self::NFSE_ID.'/danfse', $nfse->links?->danfse);
        self::assertNull($nfse->substituted_by);
        self::assertNull($nfse->attention);
    }

    public function test_unknown_enum_value_does_not_break_parsing(): void
    {
        $values = $this->fixture('nfse_view');
        $values['status'] = 'STATUS_DO_FUTURO';

        $nfse = FiscalNfseSdkNfseViewDto::from($values);

        self::assertSame('STATUS_DO_FUTURO', $nfse->status);
        self::assertNull($nfse->statusEnum());
    }

    public function test_lists_not_included_stay_null(): void
    {
        $values = $this->fixture('nfse_view');
        unset($values['nfse_items'], $values['nfse_events']);

        $nfse = FiscalNfseSdkNfseViewDto::from($values);

        self::assertNull($nfse->nfse_items);
        self::assertNull($nfse->nfse_events);
        self::assertSame([], $nfse->nfse_order_items);
    }

    public function test_attention_comes_typed(): void
    {
        $values = $this->fixture('nfse_view');
        $values['attention'] = ['reason' => 'RECOVERY_EXHAUSTED', 'message' => 'Consulta esgotada sem desfecho.', 'occurred_at' => '2026-10-01T12:00:00Z'];

        $nfse = FiscalNfseSdkNfseViewDto::from($values);

        self::assertSame('RECOVERY_EXHAUSTED', $nfse->attention?->reason);
    }
}
