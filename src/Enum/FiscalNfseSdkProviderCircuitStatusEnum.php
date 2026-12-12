<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Estado do disjuntor de um provedor de NFS-e num ambiente.
 *
 * Espelho de `ProviderCircuitStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkProviderCircuitStatusEnum: string
{
    /** Fechado: provedor disponivel, chamadas normais */
    case CLOSED = 'CLOSED';

    /** Aberto: provedor indisponivel no ambiente (sem resposta, 5xx ou 429 seguidos) */
    case OPEN = 'OPEN';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CLOSED => 'Fechado: provedor disponivel, chamadas normais',
            self::OPEN => 'Aberto: provedor indisponivel no ambiente (sem resposta, 5xx ou 429 seguidos)',
        };
    }
}
