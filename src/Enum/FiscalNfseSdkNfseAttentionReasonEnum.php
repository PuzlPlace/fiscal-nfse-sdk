<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Motivo do alerta `nfse.attention_required`: situação que nenhuma regra automática resolve e
 * precisa de uma pessoa.
 *
 * Espelho de `NfseAttentionReasonEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseAttentionReasonEnum: string
{
    /** Teto de rodadas no provedor (`nfse.max_provider_rounds`) sem desfecho */
    case RECOVERY_EXHAUSTED = 'RECOVERY_EXHAUSTED';

    /** Certificado do prestador vencido, ilegivel, sem titular ou de outro titular */
    case CERTIFICATE_INVALID = 'CERTIFICATE_INVALID';

    /** Rejeicao do provedor que exige pessoa (`ESCALATE`: certificado, ambiente, convenio, CNC) */
    case REJECTION_ESCALATED = 'REJECTION_ESCALATED';

    /** Legado: DPS duplicada (E0014) nao adotada. Hoje a NFS-e de outra emissao rejeita a nota (`NfseRecoverService`) */
    case DUPLICATE_DPS_UNRESOLVED = 'DUPLICATE_DPS_UNRESOLVED';

    /** Nota parada em `SENT`/`IN_QUERY` sem Job que a conciliacao nao resolveu */
    case ORPHAN_UNRESOLVED = 'ORPHAN_UNRESOLVED';

    /** Cancelamento sem desfecho apos o teto de tentativas */
    case CANCELLATION_UNRESOLVED = 'CANCELLATION_UNRESOLVED';

    /** Cancelamento recusado pelo provedor por motivo que exige pessoa (autor, prazo, bloqueio) */
    case CANCELLATION_BLOCKED = 'CANCELLATION_BLOCKED';

    /** Falha interna ao montar a DPS (perfil de leiaute, prestador ausente): nada foi enviado */
    case BUILD_FAILED = 'BUILD_FAILED';

    /** NFS-e autorizada sem o XML (`DOCUMENT`) no diario e o provedor nao devolveu o documento */
    case DOCUMENT_MISSING = 'DOCUMENT_MISSING';

    /** NFS-e autorizada com valor diferente do enviado (aliquota, incidencia, reducao IBS/CBS): alterado pelo provedor */
    case PROVIDER_ADJUSTED = 'PROVIDER_ADJUSTED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::RECOVERY_EXHAUSTED => 'Teto de rodadas no provedor (`nfse.max_provider_rounds`) sem desfecho',
            self::CERTIFICATE_INVALID => 'Certificado do prestador vencido, ilegivel, sem titular ou de outro titular',
            self::REJECTION_ESCALATED => 'Rejeicao do provedor que exige pessoa (`ESCALATE`: certificado, ambiente, convenio, CNC)',
            self::DUPLICATE_DPS_UNRESOLVED => 'Legado: DPS duplicada (E0014) nao adotada. Hoje a NFS-e de outra emissao rejeita a nota (`NfseRecoverService`)',
            self::ORPHAN_UNRESOLVED => 'Nota parada em `SENT`/`IN_QUERY` sem Job que a conciliacao nao resolveu',
            self::CANCELLATION_UNRESOLVED => 'Cancelamento sem desfecho apos o teto de tentativas',
            self::CANCELLATION_BLOCKED => 'Cancelamento recusado pelo provedor por motivo que exige pessoa (autor, prazo, bloqueio)',
            self::BUILD_FAILED => 'Falha interna ao montar a DPS (perfil de leiaute, prestador ausente): nada foi enviado',
            self::DOCUMENT_MISSING => 'NFS-e autorizada sem o XML (`DOCUMENT`) no diario e o provedor nao devolveu o documento',
            self::PROVIDER_ADJUSTED => 'NFS-e autorizada com valor diferente do enviado (aliquota, incidencia, reducao IBS/CBS): alterado pelo provedor',
        };
    }
}
