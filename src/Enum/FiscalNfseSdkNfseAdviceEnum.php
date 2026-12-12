<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Enum;

/**
 * O que fazer depois de uma resposta do provedor (`provider_result.advice`): nada, corrigir e
 * reenviar, consultar, esperar ou chamar uma pessoa. A API já age sozinha nos casos automáticos, o
 * campo serve para explicar o desfecho.
 *
 * Espelho de `NfseAdviceEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfse — não edite à mão.
 */
enum FiscalNfseSdkNfseAdviceEnum: string
{
    /** Terminal: sucesso ou rejeicao definitiva (ex.: prazo de cancelamento excedido) */
    case NONE = 'none';

    /** Rejeicao de conteudo: corrigir e reenviar (o nDPS pode ser reusado com XML novo) */
    case FIX_INPUT = 'fix_input';

    /** Envio sem resposta ou DPS duplicada: consultar a DPS antes de qualquer reenvio */
    case CONSULT_DPS = 'consult_dps';

    /** Situacao ambigua da nota: consultar pela chave (ex.: evento em nota ja cancelada) */
    case CONSULT_KEY = 'consult_key';

    /** Aguardar e tentar de novo (excesso de chamadas ou consulta sem resposta) */
    case WAIT_AND_RETRY = 'wait_and_retry';

    /** Problema que exige pessoa: certificado, titular, convenio do municipio, cadastro CNC */
    case ESCALATE = 'escalate';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Terminal: sucesso ou rejeicao definitiva (ex.: prazo de cancelamento excedido)',
            self::FIX_INPUT => 'Rejeicao de conteudo: corrigir e reenviar (o nDPS pode ser reusado com XML novo)',
            self::CONSULT_DPS => 'Envio sem resposta ou DPS duplicada: consultar a DPS antes de qualquer reenvio',
            self::CONSULT_KEY => 'Situacao ambigua da nota: consultar pela chave (ex.: evento em nota ja cancelada)',
            self::WAIT_AND_RETRY => 'Aguardar e tentar de novo (excesso de chamadas ou consulta sem resposta)',
            self::ESCALATE => 'Problema que exige pessoa: certificado, titular, convenio do municipio, cadastro CNC',
        };
    }
}
