<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_payment_links` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Espelho de `NfsePaymentLinkViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfsePaymentLinkViewDto extends FiscalNfseSdkDto
{
    /** [pgto/nPag] 1..999, único na nota. */
    public ?int $n_pag = null;

    /** [pgto/idTransacao] Id da transação (end-to-end PIX, nosso número...). */
    public ?string $id_transacao = null;

    /**
     * [pgto/tpMeioPgto] 15 Boleto; 17 PIX dinâmico; 18 TED; 20 PIX chave/estático; 23 PIX automático;
     * 24 TEF.
     */
    public ?string $tp_meio_pgto = null;

    /** [pgto/CNPJReceb] */
    public ?string $cnpj_receb = null;

    /** [pgto/CNPJBasePSP] Raiz do PSP/banco. */
    public ?string $cnpj_base_psp = null;
}
