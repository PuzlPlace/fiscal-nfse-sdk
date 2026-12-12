<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Endereço do Fiscal-nfse
    |--------------------------------------------------------------------------
    |
    | URL do serviço, sem `/api` no final (ex.: https://nfse.exemplo.com.br). O SDK monta
    | cada rota acrescentando `/api/...`; uma barra ou um `/api` no final são removidos.
    |
    | Não há default: apontar para o serviço errado em silêncio é pior do que falhar na
    | primeira chamada.
    |
    */

    'base_url' => env('FISCAL_NFSE_BASE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Token da API
    |--------------------------------------------------------------------------
    |
    | O `NFSE_API_TOKEN` configurado no Fiscal-nfse, enviado como `Authorization: Bearer`. É a
    | única credencial do serviço: trate como senha.
    |
    */

    'token' => env('FISCAL_NFSE_API_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Timeouts (segundos)
    |--------------------------------------------------------------------------
    |
    | `timeout` vale para a leitura e para a requisição inteira; `connect_timeout`, para
    | abrir a conexão. Vazio ou inválido volta ao padrão (30 e 10).
    |
    */

    'timeout' => env('FISCAL_NFSE_TIMEOUT', 30),

    'connect_timeout' => env('FISCAL_NFSE_CONNECT_TIMEOUT', 10),

    /*
    |--------------------------------------------------------------------------
    | Webhooks
    |--------------------------------------------------------------------------
    |
    | `webhook_secret` é o mesmo `NFSE_WEBHOOK_SECRET` do Fiscal-nfse (`whsec_` + base64): só é
    | exigido por `webhookEventVerify()`. `webhook_tolerance` é a diferença máxima, em
    | segundos, entre o `webhook-timestamp` e o relógio local (proteção contra replay).
    |
    */

    'webhook_secret' => env('FISCAL_NFSE_WEBHOOK_SECRET'),

    'webhook_tolerance' => env('FISCAL_NFSE_WEBHOOK_TOLERANCE', 300),

];
