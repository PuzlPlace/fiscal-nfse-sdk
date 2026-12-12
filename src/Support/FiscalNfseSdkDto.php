<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support;

use Puzl\PzDto\PzDto;

/**
 * Base de todos os DTOs do SDK.
 *
 * Os DTOs são do PzDto: propriedades públicas tipadas, `from()` com cast automático (array,
 * JSON, objeto, Model) e aninhamento por `#[PzDtoAttribute]`. Esta camada existe para que o
 * SDK tenha um tipo próprio para pendurar comportamento comum sem prender o consumidor à
 * classe do pacote de DTO.
 *
 * Todo DTO do SDK declara as propriedades com default (`null` ou `[]`): eles podem ser
 * montados com `from()` ou com `new` + atribuição, e nenhum acesso esbarra em propriedade
 * não inicializada.
 */
abstract class FiscalNfseSdkDto extends PzDto
{
}
