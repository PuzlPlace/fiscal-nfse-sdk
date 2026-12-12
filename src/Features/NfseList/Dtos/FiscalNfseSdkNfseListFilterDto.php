<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseList\Dtos;

use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseFinNfseEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseProviderEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkNfseStatusEnum;
use Puzl\FiscalNfseSdk\Enum\FiscalNfseSdkTpAmbEnum;
use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkInputDto;
use Puzl\PzDto\Attributes\PzEnumAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;

/**
 * Filtro de `nfseList()`. Todos os campos são opcionais. A lista vem da nota mais nova para a
 * mais antiga, paginada por cursor.
 */
final class FiscalNfseSdkNfseListFilterDto extends FiscalNfseSdkInputDto
{
    /** Itens por página, 1 a 100 (padrão 15). */
    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Cursor: o `next_page` da página anterior. */
    #[PzLength(max: 1024)]
    public ?string $page = null;

    /** Só a nota ativa da referência. */
    #[PzLength(max: 64)]
    public ?string $reference = null;

    /** Chave de acesso da NFS-e, 50 caracteres. */
    #[PzLength(min: 50, max: 50)]
    public ?string $ch_nfse = null;

    /** Id da nota no provedor municipal. */
    #[PzLength(max: 100)]
    public ?string $provider_reference = null;

    /** `public_id` do emitente. */
    #[PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    public ?FiscalNfseSdkTpAmbEnum $tp_amb = null;

    public ?FiscalNfseSdkNfseProviderEnum $provider = null;

    /**
     * Um ou vários estados.
     *
     * @var array<int, FiscalNfseSdkNfseStatusEnum>
     */
    #[PzEnumAttribute(FiscalNfseSdkNfseStatusEnum::class)]
    public array $status = [];

    #[PzMin(0), PzMax(99999)]
    public ?int $serie = null;

    #[PzMin(1), PzMax(999999999999999)]
    public ?int $n_dps = null;

    /** Número da NFS-e dado pelo provedor. */
    #[PzMin(1), PzMax(9999999999999)]
    public ?int $n_nfse = null;

    /** Emissão (`dh_emi`) a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/')]
    public ?string $from = null;

    /** Emissão (`dh_emi`) até, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/')]
    public ?string $to = null;

    public ?FiscalNfseSdkNfseFinNfseEnum $fin_nfse = null;

    /** CNPJ ou CPF do tomador, sem máscara. */
    #[PzLength(min: 11, max: 14)]
    public ?string $taker_document = null;

    #[PzLength(max: 64)]
    public ?string $external_id = null;
}
