<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Features\Shared\Dtos;

use Puzl\FiscalNfseSdk\Features\Shared\Dtos\Nfse\FiscalNfseSdkNfseViewDto;

/**
 * Resultado das operações que devolvem UMA NFS-e: emitir, substituir, consultar, sincronizar e
 * descartar. A nota vem em `nfse` também quando a operação só foi aceita, como está no momento,
 * com o estado (`PENDING`, `SENT`...) que o processamento vai mudar.
 *
 * Na emissão e na substituição: 201 = aceita (nota nova ou reenvio corrigido de uma rejeitada).
 * 200 = a mesma `reference` com o mesmo conteúdo: a nota volta no estado atual (em processamento
 * ou com desfecho) e nada foi refeito. No sync: 202.
 */
final class FiscalNfseSdkNfseResultDto extends FiscalNfseSdkResultDto
{
    public ?FiscalNfseSdkNfseViewDto $nfse = null;

    /**
     * A API aceitou e vai processar em segundo plano: 201 na emissão e na substituição, 202 no
     * sync. O desfecho chega por webhook. A repetição de uma emissão (200) não conta.
     */
    public function isAccepted(): bool
    {
        return ! $this->has_error && in_array($this->http_status, [201, 202], true);
    }
}
