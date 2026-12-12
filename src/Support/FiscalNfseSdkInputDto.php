<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support;

/**
 * Base dos DTOs de ENTRADA (corpo ou query string de uma chamada à API).
 *
 * As regras de formato ficam nos atributos de validação do PzDto, espelhando as do Request
 * da API. Elas valem em dois momentos:
 *
 * - no `from()`, que lança `PzDtoValidationException` com os erros de todos os campos
 *   (inclusive aninhados, em notação de ponto: `nfse_items.0.x_desc`);
 * - de novo dentro do SDK, antes de cada chamada (`validationErrors()`), para cobrir o DTO
 *   montado com `new` + atribuição. Aí a falha não lança: volta no resultado como
 *   `FNS-3001`, sem ir à rede, no mesmo formato de erro que a API usaria.
 */
abstract class FiscalNfseSdkInputDto extends FiscalNfseSdkDto
{
    /**
     * O que vai para a API: enums viram o valor, decimais viram string na escala da API,
     * DTOs aninhados descem recursivamente e campos `null` ficam de fora.
     *
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return FiscalNfseSdkPayload::of($this);
    }

    /**
     * Erros de validação deste DTO e de todos os aninhados, sem lançar exceção.
     *
     * @return array<string, array<int, string>> ['campo.caminho' => ['mensagem', ...]]
     */
    public function validationErrors(): array
    {
        return FiscalNfseSdkValidator::errors($this);
    }
}
