<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseList\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseFinNfseEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Item da listagem de NFS-e: identificação, estado e valores principais. O objeto completo vem de
 * `nfseFind()`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseListItemViewDto extends FiscalNfseSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** FK para issuers (RESTRICT — não se apaga emitente com notas). */
    public ?string $issuer_id = null;

    /**
     * Referência de negócio OBRIGATÓRIA enviada pelo integrador (id do pedido/OS/contrato no ERP,
     * UUID...). Chave de idempotência PERMANENTE da emissão: mesma reference → mesma nota. Consultável
     * em GET /api/fiscal/nfses?reference=.
     */
    public ?string $reference = null;

    /** Identificador técnico da origem no ERP. */
    public ?string $external_id = null;

    /**
     * PENDING (numerada, aguardando o envio) → SIGNED (bytes assinados; reenvio usa os mesmos) → SENT
     * → IN_QUERY (NO_RESPONSE: pode ter sido processada; a API consulta de novo) → AUTHORIZED |
     * REJECTED | DISCARDED. REJECTED → PENDING (reenvio corrigido). AUTHORIZED → CANCELED |
     * SUBSTITUTED | BLOCKED; BLOCKED → AUTHORIZED (desbloqueio 305103).
     *
     * Valor de FiscalNfseSdkNfseStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /**
     * [tpAmb] 1=Produção; 2=Homologação. Sem default de propósito (evita produção por engano).
     *
     * Valor de FiscalNfseSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /**
     * Provedor da nota, copiado de issuers.provider na criação. Nunca muda (o adapter da nota sai
     * daqui).
     *
     * Valor de FiscalNfseSdkNfseProviderEnum; use `providerEnum()`.
     */
    public ?string $provider = null;

    /**
     * [serie] 1..5 dígitos; faixa conforme o tipo de emissor (E0010). NT 009:
     * [0-9]{1,4}|[0-8][0-9]{4}. reservada na criação (PENDING).
     */
    public ?int $serie = null;

    /**
     * [nDPS] 1..15 dígitos. reservado na criação (PENDING); o reenvio corrigido de REJECTED reusa o
     * mesmo número na mesma linha.
     */
    public ?int $n_dps = null;

    /** [nNFSe] Sequencial gerado pela Sefin por emitente. */
    public ?int $n_nfse = null;

    /**
     * Chave (50): cMun(7)+ambGer(1)+tpInsc(1)+inscrição(14)+nNFSe(13)+AAMM(4)+cNum(9)+DV(1).
     * infNFSe/@Id = NFS + chave.
     */
    public ?string $ch_nfse = null;

    /**
     * Id da nota no provedor (agregador). NULL no Nacional. Casa webhook/polling do provedor com a
     * nota.
     */
    public ?string $provider_reference = null;

    /** Protocolo do lote no provedor municipal. NULL no Nacional. */
    public ?string $provider_protocol = null;

    /** Código de verificação do provedor municipal (ou do agregador, se houver). NULL no Nacional. */
    public ?string $provider_verification_code = null;

    /**
     * [finNFSe] 0=Regular; 1=Ajuste de crédito; 2=Ajuste de débito (1/2 só NT 009). Em produção fica
     * em IBSCBS.
     *
     * Valor de FiscalNfseSdkNfseFinNfseEnum; use `finNfseEnum()`.
     */
    public ?string $fin_nfse = null;

    /** [dCompet] Competência (início da prestação), no fuso da UF do prestador; <= dhEmi (E0015). */
    public ?string $d_compet = null;

    /** [vServPrest/vServ] No 99.03: pCopropriedade x vTotOper. */
    public ?string $v_serv = null;

    /** [valores/vLiq] vServ - descontos - retenções. */
    public ?string $v_liq = null;

    /** [infDPS/dhEmi] Emissao da DPS em UTC (nula antes da assinatura). */
    public ?string $dh_emi = null;

    /** Quando o desfecho autorizado foi registrado (UTC). */
    public ?string $authorized_at = null;

    /** Registro do evento de cancelamento (UTC). */
    public ?string $canceled_at = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function statusEnum(): ?FiscalNfseSdkNfseStatusEnum
    {
        return $this->status === null ? null : FiscalNfseSdkNfseStatusEnum::tryFrom($this->status);
    }

    public function tpAmbEnum(): ?FiscalNfseSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfseSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function providerEnum(): ?FiscalNfseSdkNfseProviderEnum
    {
        return $this->provider === null ? null : FiscalNfseSdkNfseProviderEnum::tryFrom($this->provider);
    }

    public function finNfseEnum(): ?FiscalNfseSdkNfseFinNfseEnum
    {
        return $this->fin_nfse === null ? null : FiscalNfseSdkNfseFinNfseEnum::tryFrom($this->fin_nfse);
    }
}
