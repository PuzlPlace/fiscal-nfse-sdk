<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\FiscalNfseSdkResultDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Linha do tempo de uma NFS-e (`nfseTimeline()`), da mais recente para a mais antiga: mudanças
 * de estado, decisões e cada troca de XML com o provedor (`xml_log_id` baixa o XML por
 * `nfseTimelineXml()`). Nota inexistente, 404.
 */
final class FiscalNfseSdkNfseTimelineResultDto extends FiscalNfseSdkResultDto
{
    /** @var array<int, FiscalNfseSdkNfseTimelineItemViewDto> */
    #[PzDtoAttribute(FiscalNfseSdkNfseTimelineItemViewDto::class)]
    public array $items = [];
}
