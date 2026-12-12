<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Exception;

use Exception;

/**
 * Raiz das exceções do SDK.
 *
 * Estende `\Exception` (e não uma exceção do Laravel) para que um `catch (Exception)` já
 * existente no projeto consumidor continue valendo.
 *
 * Falha do Fiscal-nfse NÃO passa por aqui: validação, regra de negócio, provedor fora do ar ou rede
 * caída chegam no retorno, em `FiscalNfseSdkResultDto::$has_error`. O que herda desta classe é
 * erro de integração — configuração ausente ou inválida.
 */
abstract class FiscalNfseSdkException extends Exception
{
}
