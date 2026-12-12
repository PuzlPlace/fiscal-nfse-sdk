<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * Códigos de erro que chegam em `FiscalNfseSdkResultDto::$error_code`.
 *
 * Duas origens convivem aqui:
 *
 * - a API: o campo `code` do envelope de erro `{code, message, errors}` — o catálogo `FNS-*`
 *   e os simbólicos que o catálogo não define (`NOT_FOUND`, `BUSINESS_ERROR`...);
 * - o próprio SDK, quando a falha é detectada do lado de cá: rede, resposta fora do
 *   contrato, webhook que não passou na verificação.
 *
 * Rejeição do provedor NÃO é erro HTTP: uma nota rejeitada é uma chamada bem-sucedida cuja
 * nota está `REJECTED`, com o código e a mensagem em `nfse->provider_result`.
 *
 * O código é contrato estável. A mensagem pode mudar. Ramifique por este enum, e sempre com
 * um `default`: o DTO guarda `string $error_code` e `getErrorCode()` devolve `null` para um
 * código que esta versão do SDK ainda não conhece.
 */
enum FiscalNfseSdkErrorCodeEnum: string
{
    // ------------------------------------------------------------------
    // API — autenticação e limites
    // ------------------------------------------------------------------

    /** 401 — sem `Authorization: Bearer` ou fora do formato */
    case AUTH_MISSING = 'FNS-1001';

    /** 401 — token diferente do `NFSE_API_TOKEN` do serviço */
    case AUTH_INVALID = 'FNS-1002';

    /** 429 — limite de requisições por minuto excedido */
    case TOO_MANY_REQUESTS = 'FNS-1006';

    /** 401 — requisição sem autenticação válida */
    case UNAUTHENTICATED = 'UNAUTHENTICATED';

    /** 403 — autenticado, porém sem permissão */
    case FORBIDDEN = 'FORBIDDEN';

    // ------------------------------------------------------------------
    // API — idempotência e concorrência
    // ------------------------------------------------------------------

    /** 409 — mesma `reference` (ou o mesmo recurso) ainda em processamento: repita em instantes */
    case REFERENCE_IN_PROGRESS = 'FNS-2001';

    /** 422 — `reference` de nota finalizada reenviada com outro conteúdo */
    case REFERENCE_CONFLICT = 'FNS-2003';

    // ------------------------------------------------------------------
    // API — entrada
    // ------------------------------------------------------------------

    /** 422 — falha de validação; detalhes por campo em `errors` (o SDK usa o mesmo código) */
    case VALIDATION_ERROR = 'FNS-3001';

    /** 422 — a NFS-e viola uma regra fiscal e não foi enviada ao provedor */
    case FISCAL_RULE_VIOLATION = 'FNS-3002';

    /** 413 — corpo acima do limite do servidor */
    case PAYLOAD_TOO_LARGE = 'PAYLOAD_TOO_LARGE';

    // ------------------------------------------------------------------
    // API — emitente, certificado e numeração
    // ------------------------------------------------------------------

    /** 409 — emitente não pronto no ambiente (certificado, série ativa) */
    case ISSUER_NOT_READY = 'FNS-4001';

    /** 409 — certificado digital do emitente vencido */
    case CERTIFICATE_EXPIRED = 'FNS-4002';

    /** 422 — PFX ou senha inválidos, ou CNPJ-base diferente do emitente */
    case CERTIFICATE_INVALID = 'FNS-4003';

    /** 409 — série esgotada: o último número já foi usado */
    case SERIES_EXHAUSTED = 'FNS-4004';

    /** 422 — série de numeração MANUAL: a emissão precisa informar `n_dps` */
    case SERIES_NUMBER_REQUIRED = 'FNS-4005';

    /** 422 — série de numeração AUTO: a emissão não pode informar `n_dps` */
    case SERIES_NUMBER_NOT_ALLOWED = 'FNS-4006';

    // ------------------------------------------------------------------
    // API — estado do documento
    // ------------------------------------------------------------------

    /** 404 — recurso inexistente (ou `public_id` fora do formato ULID) */
    case NOT_FOUND = 'NOT_FOUND';

    /** 406 — regra de negócio sem código específico */
    case BUSINESS_ERROR = 'BUSINESS_ERROR';

    /** 409 — operação não permitida no estado atual (cancelar nota não autorizada, XML ainda inexistente...) */
    case OPERATION_NOT_ALLOWED = 'FNS-5001';

    /** 422 — o provedor da nota não oferece a operação (ex.: substituição) */
    case OPERATION_NOT_SUPPORTED = 'FNS-5002';

    /** 409 — `n_dps` informado (série MANUAL) já usado por outra nota da série */
    case NUMBER_IN_USE = 'FNS-5004';

    // ------------------------------------------------------------------
    // API — disponibilidade
    // ------------------------------------------------------------------

    /** 503 — provedor indisponível para a operação (disjuntor aberto ou emitente bloqueado por excesso de chamadas) */
    case PROVIDER_UNAVAILABLE = 'FNS-6001';

    /** 503 — conflito transitório no banco da API: repetir em instantes resolve */
    case TEMPORARILY_UNAVAILABLE = 'TEMPORARILY_UNAVAILABLE';

    /** 500 — falha inesperada no Fiscal-nfse (inclui token não configurado no servidor) */
    case INTERNAL_ERROR = 'FNS-9001';

    // ------------------------------------------------------------------
    // Detectados pelo SDK
    // ------------------------------------------------------------------

    /** Sem resposta do Fiscal-nfse: DNS, conexão recusada, TLS ou timeout. A operação pode ou não ter sido feita. */
    case CONNECTION_FAILED = 'CONNECTION_FAILED';

    /** O Fiscal-nfse respondeu fora do contrato (corpo que não é o envelope JSON esperado). */
    case UNEXPECTED_RESPONSE = 'UNEXPECTED_RESPONSE';

    /** O webhook não passou na verificação: assinatura, `webhook-id`, timestamp ou corpo. */
    case WEBHOOK_INVALID = 'WEBHOOK_INVALID';

    /** Status HTTP com que este código chega (ou, nos do SDK, o que ele atribui). */
    public function httpStatus(): int
    {
        return match ($this) {
            self::AUTH_MISSING, self::AUTH_INVALID, self::UNAUTHENTICATED, self::WEBHOOK_INVALID => 401,
            self::FORBIDDEN => 403,
            self::NOT_FOUND => 404,
            self::BUSINESS_ERROR => 406,
            self::REFERENCE_IN_PROGRESS,
            self::ISSUER_NOT_READY,
            self::CERTIFICATE_EXPIRED,
            self::SERIES_EXHAUSTED,
            self::OPERATION_NOT_ALLOWED,
            self::NUMBER_IN_USE => 409,
            self::PAYLOAD_TOO_LARGE => 413,
            self::REFERENCE_CONFLICT,
            self::VALIDATION_ERROR,
            self::FISCAL_RULE_VIOLATION,
            self::CERTIFICATE_INVALID,
            self::SERIES_NUMBER_REQUIRED,
            self::SERIES_NUMBER_NOT_ALLOWED,
            self::OPERATION_NOT_SUPPORTED => 422,
            self::TOO_MANY_REQUESTS => 429,
            self::INTERNAL_ERROR => 500,
            self::UNEXPECTED_RESPONSE => 502,
            self::PROVIDER_UNAVAILABLE, self::TEMPORARILY_UNAVAILABLE => 503,
            self::CONNECTION_FAILED => 504,
        };
    }

    /**
     * Repetir a MESMA chamada daqui a pouco tende a funcionar?
     *
     * Vale para espera (429, lock ocupado, provedor ou banco indisponíveis) e para falha de rede.
     * Repetir uma emissão é seguro: ela é idempotente pela `reference`. Erro de dado ou de
     * estado (422, 409 de regra) não muda sozinho. Repetir só gasta cota.
     */
    public function isRetryable(): bool
    {
        return match ($this) {
            self::TOO_MANY_REQUESTS,
            self::REFERENCE_IN_PROGRESS,
            self::PROVIDER_UNAVAILABLE,
            self::TEMPORARILY_UNAVAILABLE,
            self::INTERNAL_ERROR,
            self::CONNECTION_FAILED,
            self::UNEXPECTED_RESPONSE => true,
            default => false,
        };
    }

    /**
     * Separa o que é do integrador corrigir (dado, estado do documento, número) do que é
     * configuração ou infraestrutura (token errado, serviço fora do ar).
     *
     * Útil para decidir o que mostrar ao usuário final: "corrija o endereço do tomador" é dele.
     * "Token inválido" é do time que configurou a integração.
     */
    public function isClientFault(): bool
    {
        return match ($this) {
            self::REFERENCE_CONFLICT,
            self::VALIDATION_ERROR,
            self::FISCAL_RULE_VIOLATION,
            self::PAYLOAD_TOO_LARGE,
            self::ISSUER_NOT_READY,
            self::CERTIFICATE_EXPIRED,
            self::CERTIFICATE_INVALID,
            self::SERIES_EXHAUSTED,
            self::SERIES_NUMBER_REQUIRED,
            self::SERIES_NUMBER_NOT_ALLOWED,
            self::NOT_FOUND,
            self::BUSINESS_ERROR,
            self::OPERATION_NOT_ALLOWED,
            self::OPERATION_NOT_SUPPORTED,
            self::NUMBER_IN_USE => true,
            default => false,
        };
    }

    /** Descrição em português, para log e telas de erro. */
    public function label(): string
    {
        return match ($this) {
            self::AUTH_MISSING => 'Token da API ausente ou fora do formato.',
            self::AUTH_INVALID => 'Token da API inválido.',
            self::TOO_MANY_REQUESTS => 'Limite de requisições excedido.',
            self::UNAUTHENTICATED => 'Requisição sem autenticação válida.',
            self::FORBIDDEN => 'Sem permissão para a operação.',
            self::REFERENCE_IN_PROGRESS => 'Já existe uma operação em processamento para este recurso. Tente novamente em instantes.',
            self::REFERENCE_CONFLICT => 'Esta reference já pertence a uma NFS-e finalizada com outro conteúdo.',
            self::VALIDATION_ERROR => 'Dados inválidos.',
            self::FISCAL_RULE_VIOLATION => 'A NFS-e viola uma regra fiscal e não foi enviada ao provedor.',
            self::PAYLOAD_TOO_LARGE => 'Corpo da requisição acima do limite.',
            self::ISSUER_NOT_READY => 'O emitente não está pronto para operar neste ambiente.',
            self::CERTIFICATE_EXPIRED => 'O certificado digital do emitente está vencido.',
            self::CERTIFICATE_INVALID => 'O certificado digital do emitente é inválido.',
            self::SERIES_EXHAUSTED => 'A série não tem mais números disponíveis.',
            self::SERIES_NUMBER_REQUIRED => 'A série é de numeração manual. Informe o número da DPS.',
            self::SERIES_NUMBER_NOT_ALLOWED => 'A série é de numeração automática. Não informe o número da DPS.',
            self::NOT_FOUND => 'Registro não encontrado.',
            self::BUSINESS_ERROR => 'Regra de negócio violada.',
            self::OPERATION_NOT_ALLOWED => 'Operação não permitida no estado atual.',
            self::OPERATION_NOT_SUPPORTED => 'O provedor desta nota não oferece esta operação.',
            self::NUMBER_IN_USE => 'O número da DPS informado já foi usado nesta série.',
            self::PROVIDER_UNAVAILABLE => 'O provedor da NFS-e está indisponível no momento para esta operação.',
            self::TEMPORARILY_UNAVAILABLE => 'Serviço temporariamente indisponível. Tente novamente em instantes.',
            self::INTERNAL_ERROR => 'Falha inesperada no serviço de NFS-e.',
            self::CONNECTION_FAILED => 'Não foi possível falar com o serviço de NFS-e.',
            self::UNEXPECTED_RESPONSE => 'O serviço de NFS-e respondeu fora do formato esperado.',
            self::WEBHOOK_INVALID => 'Webhook inválido.',
        };
    }
}
