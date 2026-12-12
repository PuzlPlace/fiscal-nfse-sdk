<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\NfseTimeline\Dtos;

use Puzl\FiscalNfseSdk\Support\FiscalNfseSdkDto;

/**
 * Passo da linha do tempo da NFS-e: mudança de estado, decisão ou troca de XML com o provedor
 * (`kind`). Os itens vêm do mais novo para o mais antigo.
 *
 * Espelho de `NfseTimelineListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
final class FiscalNfseSdkNfseTimelineItemViewDto extends FiscalNfseSdkDto
{
    public ?string $id = null;

    public ?string $kind = null;

    public ?string $step = null;

    public ?string $status_from = null;

    public ?string $status_to = null;

    public ?string $reason = null;

    public ?string $message = null;

    public ?string $code = null;

    public ?string $service = null;

    public ?int $attempt = null;

    public ?string $outcome = null;

    public ?int $http_status = null;

    public ?string $error = null;

    public ?string $nfse_event_public_id = null;

    public ?string $related_nfse_public_id = null;

    public ?string $actor_id = null;

    public ?string $actor_name = null;

    /** XML baixavel do item (REQUEST, SIGNED ou DOCUMENT) em `timeline/xml/{xml_log_id}`. */
    public ?int $xml_log_id = null;

    /** XML da resposta (RESPONSE ou ERROR) da troca. */
    public ?int $response_xml_log_id = null;

    public ?string $created_at = null;

    public ?string $finished_at = null;
}
