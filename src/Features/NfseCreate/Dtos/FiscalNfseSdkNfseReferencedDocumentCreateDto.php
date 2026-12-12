<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseCreate\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseReferencedDocumentKindEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfse_referenced_documents` do payload de emissao (chaves = colunas da tabela, sem
 * ids/FKs).
 * NFS-e referenciada (`gRefNFSe`).
 *
 * As regras de formato espelham as do `NfseCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (tributação, município, leiaute da DPS) são da API e do provedor:
 * voltam como 422 `FNS-3002` ou como `REJECTED` + webhook `nfse.rejected`.
 *
 * Espelho de `NfseReferencedDocumentCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseReferencedDocumentCreateDto extends FiscalNfseSdkInputDto
{
    /** REF_NFSE = IBSCBS/gRefNFSe/refNFSe; PREPAID = gIBSCBS/gPagAntecipado/refNFSe (NT 009). */
    #[PzRequired]
    public ?FiscalNfseSdkNfseReferencedDocumentKindEnum $kind = null;

    /** Chave referenciada (1..99 por tipo). */
    #[PzRequired, PzLength(min: 50, max: 50), PzMatches('/^[0-9]{9}[0-9A-Z]{14}[0-9]{22}[0-9A-Z]{4}[0-9]$/D')]
    public ?string $ch_nfse = null;
}
