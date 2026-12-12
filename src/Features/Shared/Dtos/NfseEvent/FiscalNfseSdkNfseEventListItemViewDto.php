<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\NfseEvent;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventOriginEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseEventTypeEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Evento da NFS-e (cancelamento 101101, cancelamento por substituição 105102, ofícios...) com o
 * pedido, o estado e o retorno do Ambiente Nacional. É também o retorno de `nfseCancel()`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseEventListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseEventListItemViewDto extends FiscalNfseSdkDto
{
    /**
     * Identificador público (ULID) usado nas URLs/respostas da API (GET
     * nfses/{public_id}/events/{event_id}).
     */
    public ?string $public_id = null;

    /**
     * OWN = pedido feito aqui; RECEIVED = lido da consulta de eventos.
     *
     * Valor de FiscalNfseSdkNfseEventOriginEnum; use `originEnum()`.
     */
    public ?string $origin = null;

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
     * PENDING (gravado pela request, aguardando o envio), SENT (enviado; NO_RESPONSE fica aqui até
     * consultEvents decidir), REGISTERED, REJECTED. Evento RECEIVED já nasce REGISTERED.
     *
     * Valor de FiscalNfseSdkNfseEventStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /** [dhEvento] nulo enquanto PENDING (gravado antes do envio). */
    public ?string $dh_evento = null;

    /** [CNPJAutor] */
    public ?string $cnpj_autor = null;

    /** [CPFAutor] */
    public ?string $cpf_autor = null;

    /** [cMotivo] */
    public ?string $c_motivo = null;

    /** [xMotivo] */
    public ?string $x_motivo = null;

    /** [chSubstituta] 105102. */
    public ?string $ch_substituta = null;

    /** [infEvento/@Id] */
    public ?string $evt_id = null;

    /** [ambGer] 1 Municipio; 2 Sefin; 3 ADN. */
    public ?string $amb_ger = null;

    /** [nDFSe] */
    public ?int $n_dfse = null;

    /** [dhProc] registro na Sefin. */
    public ?string $dh_proc = null;

    /** Ultima falha/rejeicao (codigo + descricao do provedor). */
    public ?string $last_error = null;

    public ?FiscalNfseSdkNfseEventLinksViewDto $links = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function originEnum(): ?FiscalNfseSdkNfseEventOriginEnum
    {
        return $this->origin === null ? null : FiscalNfseSdkNfseEventOriginEnum::tryFrom($this->origin);
    }

    public function tpEventoEnum(): ?FiscalNfseSdkNfseEventTypeEnum
    {
        return $this->tp_evento === null ? null : FiscalNfseSdkNfseEventTypeEnum::tryFrom($this->tp_evento);
    }

    public function statusEnum(): ?FiscalNfseSdkNfseEventStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkNfseEventStatusEnum::tryFrom($this->status);
    }
}
