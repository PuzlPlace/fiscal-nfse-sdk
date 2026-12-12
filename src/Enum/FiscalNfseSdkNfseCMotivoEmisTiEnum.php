<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Motivo da emissão da DPS pelo tomador/intermediário (`cMotivoEmisTI`).
 *
 * Espelho de `NfseCMotivoEmisTiEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseCMotivoEmisTiEnum: string
{
    /** Importação de serviço */
    case SERVICE_IMPORT = '1';

    /** Tomador/intermediário obrigado a emitir pela legislação municipal */
    case MUNICIPAL_OBLIGATION = '2';

    /** Recusa ou impossibilidade de emissão pelo prestador */
    case PROVIDER_REFUSAL = '3';

    /** Rejeição da NFS-e emitida pelo prestador */
    case PROVIDER_NFSE_REJECTED = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SERVICE_IMPORT => 'Importação de serviço',
            self::MUNICIPAL_OBLIGATION => 'Tomador/intermediário obrigado a emitir pela legislação municipal',
            self::PROVIDER_REFUSAL => 'Recusa ou impossibilidade de emissão pelo prestador',
            self::PROVIDER_NFSE_REJECTED => 'Rejeição da NFS-e emitida pelo prestador',
        };
    }
}
