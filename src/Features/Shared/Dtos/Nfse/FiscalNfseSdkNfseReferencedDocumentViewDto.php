<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseReferencedDocumentKindEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * `nfse_referenced_documents` na leitura da NFS-e: as colunas da tabela, sem `id` nem FK interna.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfseReferencedDocumentViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseReferencedDocumentViewDto extends FiscalNfseSdkDto
{
    /**
     * REF_NFSE = IBSCBS/gRefNFSe/refNFSe; PREPAID = gIBSCBS/gPagAntecipado/refNFSe (NT 009).
     *
     * Valor de FiscalNfseSdkNfseReferencedDocumentKindEnum; use `kindEnum()`.
     */
    public ?string $kind = null;

    /** Chave referenciada (1..99 por tipo). */
    public ?string $ch_nfse = null;

    public function kindEnum(): ?FiscalNfseSdkNfseReferencedDocumentKindEnum
    {
        return $this->kind === null ? null : FiscalNfseSdkNfseReferencedDocumentKindEnum::tryFrom($this->kind);
    }
}
