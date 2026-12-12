<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * [cMotivo] Motivo da substituição de uma NFS-e (`subst_c_motivo`).
 *
 * Espelho de `NfseSubstCMotivoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseSubstCMotivoEnum: string
{
    /** Desenquadramento de NFS-e do Simples Nacional */
    case SN_EXCLUSION = '01';

    /** Enquadramento de NFS-e no Simples Nacional */
    case SN_INCLUSION = '02';

    /** Inclusão retroativa de imunidade/isenção */
    case IMMUNITY_INCLUSION = '03';

    /** Exclusão retroativa de imunidade/isenção */
    case IMMUNITY_EXCLUSION = '04';

    /** Rejeição pelo tomador/intermediário */
    case TAKER_REJECTION = '05';

    /** Outros */
    case OTHER = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SN_EXCLUSION => 'Desenquadramento de NFS-e do Simples Nacional',
            self::SN_INCLUSION => 'Enquadramento de NFS-e no Simples Nacional',
            self::IMMUNITY_INCLUSION => 'Inclusão retroativa de imunidade/isenção',
            self::IMMUNITY_EXCLUSION => 'Exclusão retroativa de imunidade/isenção',
            self::TAKER_REJECTION => 'Rejeição pelo tomador/intermediário',
            self::OTHER => 'Outros',
        };
    }
}
