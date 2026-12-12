<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Motivo do cancelamento da NFS-e (`cMotivo` do evento 101101), em `nfseCancel()`.
 */
enum FiscalNfseSdkNfseCancelReasonEnum: string
{
    /** Erro na emissão */
    case ISSUANCE_ERROR = '1';

    /** Serviço não prestado */
    case SERVICE_NOT_PROVIDED = '2';

    /** Outros */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ISSUANCE_ERROR => 'Erro na emissão',
            self::SERVICE_NOT_PROVIDED => 'Serviço não prestado',
            self::OTHER => 'Outros',
        };
    }
}
