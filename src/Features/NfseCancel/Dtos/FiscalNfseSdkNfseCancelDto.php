<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCancel\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseCancelReasonEnum;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkCleanTextLength;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Pedido de cancelamento (evento 101101) — entrada de `nfseCancel()`.
 *
 * Só nota `AUTHORIZED` (bloqueada por ofício não cancela). O prazo e as regras do município são
 * do provedor: fora deles o pedido é rejeitado e chega `nfse.cancellation_rejected`.
 */
final class FiscalNfseSdkNfseCancelDto extends FiscalNfseSdkInputDto
{
    /** [cMotivo] Motivo do cancelamento. */
    #[PzRequired]
    public ?FiscalNfseSdkNfseCancelReasonEnum $c_motivo = null;

    /** [xMotivo] Justificativa, 15 a 255 caracteres (contados sem quebras de linha e espaços repetidos). */
    #[PzRequired, PzLength(min: 15, max: 255), FiscalNfseSdkCleanTextLength(15, 255)]
    public ?string $x_motivo = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(FiscalNfseSdkNfseCancelReasonEnum $cMotivo, string $xMotivo): self
    {
        return self::from(['c_motivo' => $cMotivo, 'x_motivo' => $xMotivo]);
    }
}
