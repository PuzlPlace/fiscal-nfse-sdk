<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Estado de uma tentativa de entrega de webhook.
 *
 * Espelho de `WebhookDeliveryStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkWebhookDeliveryStatusEnum: string
{
    /** Agendada */
    case PENDING = 'PENDING';

    /** Entregue (resposta 2xx) */
    case SUCCEEDED = 'SUCCEEDED';

    /** Falhou, havera nova tentativa */
    case FAILED = 'FAILED';

    /** Tentativas esgotadas */
    case EXHAUSTED = 'EXHAUSTED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Agendada',
            self::SUCCEEDED => 'Entregue (resposta 2xx)',
            self::FAILED => 'Falhou, havera nova tentativa',
            self::EXHAUSTED => 'Tentativas esgotadas',
        };
    }
}
