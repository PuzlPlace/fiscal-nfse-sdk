<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support;

use Puzl\PzDto\PzDto;
use Puzl\PzDto\Exceptions\PzDtoValidationException;

/**
 * Valida um DTO e todos os aninhados, juntando os erros com o caminho em notação de ponto.
 *
 * O `assertValid()` do PzDto confere só o nível em que é chamado; aqui ele é aplicado em cada
 * DTO da árvore. É o que pega o DTO montado com `new` + atribuição, que não passou pelo
 * `from()`.
 *
 * @internal
 */
final class FiscalNfseSdkValidator
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function errors(PzDto $dto, string $prefix = ''): array
    {
        $errors = [];

        try {
            $dto->assertValid();
        } catch (PzDtoValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                $errors[$prefix.$field] = array_values(array_map('strval', (array) $messages));
            }
        }

        foreach (get_object_vars($dto) as $name => $value) {
            if ($value instanceof PzDto) {
                $errors += self::errors($value, $prefix.$name.'.');

                continue;
            }

            if (is_array($value)) {
                foreach ($value as $index => $item) {
                    if ($item instanceof PzDto) {
                        $errors += self::errors($item, $prefix.$name.'.'.$index.'.');
                    }
                }
            }
        }

        return $errors;
    }
}
