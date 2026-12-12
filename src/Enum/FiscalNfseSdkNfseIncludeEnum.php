<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Listas 1:N da NFS-e que `nfseFind()` só traz quando pedidas (`?include=`). Sem elas, as
 * propriedades correspondentes do `FiscalNfseSdkNfseViewDto` vêm vazias.
 *
 * Para trazer tudo: `nfseFind($id, ...FiscalNfseSdkNfseIncludeEnum::cases())`.
 */
enum FiscalNfseSdkNfseIncludeEnum: string
{
    /** Itens do serviço (detalhamento informativo de `x_desc_serv`) */
    case ITEMS = 'nfse_items';

    /** Eventos (cancelamento, substituição, ofícios), resumidos */
    case EVENTS = 'nfse_events';
}
