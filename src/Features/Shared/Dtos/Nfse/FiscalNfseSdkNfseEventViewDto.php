<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventOriginEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Evento da NFS-e (`nfse_events`) resumido, no `?include=nfse_events`: tipo, sequencia, origem,
 * estado e o ultimo erro. A lista completa, com o XML e o PDF de cada um, fica em `GET
 * nfses/{id}/events`. Datas em UTC `Y-m-d\TH:i:s\Z`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseEventViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseEventViewDto extends FiscalNfseSdkDto
{
    /**
     * Identificador público (ULID) usado nas URLs/respostas da API (GET
     * nfses/{public_id}/events/{event_id}).
     */
    public ?string $public_id = null;

    /**
     * [tpEvento] 101101 Cancelamento; 105102 Canc. por substituição; 101103 Pedido de análise fiscal;
     * 105104/105105 Deferido/indeferido; 202201/203202/204203 Confirmação prest./toma./interm.; 205204
     * Confirmação tácita; 202205/203206/204207 Rejeição; 205208 Anulação da rejeição; 305101 Canc. por
     * ofício; 305102/305103 Bloqueio/desbloqueio.
     *
     * Valor de FiscalNfseSdkNfseEventTypeEnum; use `tpEventoEnum()`.
     */
    public ?string $tp_evento = null;

    /** [nSeqEvento] Por tipo; eventos únicos = 1. */
    public ?int $n_seq_evento = null;

    /**
     * OWN = pedido feito aqui; RECEIVED = evento de terceiro (tomador, município) lido do ADN.
     *
     * Valor de FiscalNfseSdkNfseEventOriginEnum; use `originEnum()`.
     */
    public ?string $origin = null;

    /**
     * PENDING (gravado pela request, aguardando o envio), SENT (enviado; NO_RESPONSE fica aqui até
     * consultEvents decidir), REGISTERED, REJECTED. Evento RECEIVED já nasce REGISTERED.
     *
     * Valor de FiscalNfseSdkNfseEventStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /**
     * [cMotivo] 101101/101103: 1 Erro na emissão; 2 Serviço não prestado; 9 Outros. 105102: 01..05/99.
     * Rejeições: 1..5/9.
     */
    public ?string $c_motivo = null;

    /** [xMotivo] 15..255. */
    public ?string $x_motivo = null;

    /** Última falha (comunicação/validação/rejeição) para exibição rápida. */
    public ?string $last_error = null;

    /** [dhEvento] Instante do pedido do evento. */
    public ?string $dh_evento = null;

    /** [dhProc] Registro do evento na Sefin. */
    public ?string $dh_proc = null;

    public ?string $created_at = null;

    public function tpEventoEnum(): ?FiscalNfseSdkNfseEventTypeEnum
    {
        return $this->tp_evento === null ? null : FiscalNfseSdkNfseEventTypeEnum::tryFrom($this->tp_evento);
    }

    public function originEnum(): ?FiscalNfseSdkNfseEventOriginEnum
    {
        return $this->origin === null ? null : FiscalNfseSdkNfseEventOriginEnum::tryFrom($this->origin);
    }

    public function statusEnum(): ?FiscalNfseSdkNfseEventStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkNfseEventStatusEnum::tryFrom($this->status);
    }
}
