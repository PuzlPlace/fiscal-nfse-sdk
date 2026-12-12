<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Quem originou o evento: o integrador, pela API, ou o Ambiente Nacional (evento recebido).
 *
 * Espelho de `NfseEventOriginEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseEventOriginEnum: string
{
    /** Pedido feito por este serviço */
    case OWN = 'OWN';

    /** Evento de terceiro lido na consulta de eventos */
    case RECEIVED = 'RECEIVED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::OWN => 'Pedido feito por este serviço',
            self::RECEIVED => 'Evento de terceiro lido na consulta de eventos',
        };
    }
}
