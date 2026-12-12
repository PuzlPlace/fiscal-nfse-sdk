<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Escolha do documento de ajuste da BC (não é tag) (`docAjusteBC | docDedRed`).
 *
 * Espelho de `NfseBcAdjustmentDocKindEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseBcAdjustmentDocKindEnum: string
{
    /** Documento fiscal eletrônico nacional */
    case DFE_NACIONAL = 'DFE_NACIONAL';

    /** Outro documento fiscal */
    case DOC_FISCAL_OUTRO = 'DOC_FISCAL_OUTRO';

    /** Outro documento */
    case DOC_OUTRO = 'DOC_OUTRO';

    /** NFS-e municipal (leiaute de produção) */
    case NFSE_MUN = 'NFSE_MUN';

    /** Nota fiscal de serviço em papel (leiaute de produção) */
    case NF_NFS = 'NF_NFS';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::DFE_NACIONAL => 'Documento fiscal eletrônico nacional',
            self::DOC_FISCAL_OUTRO => 'Outro documento fiscal',
            self::DOC_OUTRO => 'Outro documento',
            self::NFSE_MUN => 'NFS-e municipal (leiaute de produção)',
            self::NF_NFS => 'Nota fiscal de serviço em papel (leiaute de produção)',
        };
    }
}
