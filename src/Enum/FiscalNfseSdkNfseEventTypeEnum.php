<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Tipo de evento da NFS-e (`tpEvento`) que a API registra ou recebe do Ambiente Nacional.
 *
 * Espelho de `NfseEventTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseEventTypeEnum: string
{
    /** Cancelamento */
    case CANCELLATION = '101101';

    /** Solicitação de análise fiscal para cancelamento */
    case CANCELLATION_ANALYSIS = '101103';

    /** Cancelamento por substituição */
    case SUBSTITUTION_CANCELLATION = '105102';

    /** Análise fiscal de cancelamento deferida */
    case CANCELLATION_ANALYSIS_GRANTED = '105104';

    /** Análise fiscal de cancelamento indeferida */
    case CANCELLATION_ANALYSIS_DENIED = '105105';

    /** Confirmação do prestador */
    case PROVIDER_CONFIRMATION = '202201';

    /** Rejeição do prestador */
    case PROVIDER_REJECTION = '202205';

    /** Confirmação do tomador */
    case TAKER_CONFIRMATION = '203202';

    /** Rejeição do tomador */
    case TAKER_REJECTION = '203206';

    /** Confirmação do intermediário */
    case INTERMEDIARY_CONFIRMATION = '204203';

    /** Rejeição do intermediário */
    case INTERMEDIARY_REJECTION = '204207';

    /** Confirmação tácita */
    case TACIT_CONFIRMATION = '205204';

    /** Anulação da rejeição */
    case REJECTION_ANNULMENT = '205208';

    /** Cancelamento por ofício */
    case OFFICIAL_CANCELLATION = '305101';

    /** Bloqueio por ofício */
    case OFFICIAL_BLOCK = '305102';

    /** Desbloqueio por ofício */
    case OFFICIAL_UNBLOCK = '305103';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CANCELLATION => 'Cancelamento',
            self::CANCELLATION_ANALYSIS => 'Solicitação de análise fiscal para cancelamento',
            self::SUBSTITUTION_CANCELLATION => 'Cancelamento por substituição',
            self::CANCELLATION_ANALYSIS_GRANTED => 'Análise fiscal de cancelamento deferida',
            self::CANCELLATION_ANALYSIS_DENIED => 'Análise fiscal de cancelamento indeferida',
            self::PROVIDER_CONFIRMATION => 'Confirmação do prestador',
            self::PROVIDER_REJECTION => 'Rejeição do prestador',
            self::TAKER_CONFIRMATION => 'Confirmação do tomador',
            self::TAKER_REJECTION => 'Rejeição do tomador',
            self::INTERMEDIARY_CONFIRMATION => 'Confirmação do intermediário',
            self::INTERMEDIARY_REJECTION => 'Rejeição do intermediário',
            self::TACIT_CONFIRMATION => 'Confirmação tácita',
            self::REJECTION_ANNULMENT => 'Anulação da rejeição',
            self::OFFICIAL_CANCELLATION => 'Cancelamento por ofício',
            self::OFFICIAL_BLOCK => 'Bloqueio por ofício',
            self::OFFICIAL_UNBLOCK => 'Desbloqueio por ofício',
        };
    }
}
