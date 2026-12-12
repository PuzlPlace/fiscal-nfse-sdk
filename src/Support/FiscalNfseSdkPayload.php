<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support;

use BackedEnum;
use Puzl\PzDto\PzDto;
use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use ReflectionClass;
use ReflectionProperty;
use UnitEnum;

/**
 * Serializa um DTO de entrada no formato que a API espera.
 *
 * Por que não o `toArray()` do PzDto: ele exporta float como float, e a API recebe todo
 * decimal como string (regex `^\d{1,13}(\.\d{1,2})?$`). Mandar `0.1 + 0.2` cru viraria
 * `0.30000000000000004` e um 422. Aqui cada campo com `#[FiscalNfseSdkDecimal]` sai como string
 * validada: int e float na forma mínima (`150.5`), string como veio (`"150.50"`). O mesmo
 * valor como float ou como string gera corpos diferentes — e hashes de idempotência
 * diferentes; ao repetir uma emissão, monte o DTO do mesmo jeito.
 *
 * Campos `null` e listas vazias ficam de fora: para a API, ausente, nulo e lista vazia
 * dizem o mesmo, e o corpo mínimo mantém estável o hash de idempotência da emissão (calculado
 * sobre o JSON enviado). Quem precisa mandar uma lista vazia de propósito (as séries de um
 * emitente) acrescenta a chave no próprio `toPayload()`.
 *
 * @internal
 */
final class FiscalNfseSdkPayload
{
    /** @var array<class-string, array<string, FiscalNfseSdkDecimal>> */
    private static array $decimals = [];

    /**
     * @return array<string, mixed>
     */
    public static function of(PzDto $dto): array
    {
        $decimals = self::decimalsOf($dto);
        $payload = [];

        // Chamado de fora da classe do DTO, `get_object_vars` só enxerga as propriedades
        // públicas — o estado interno do PzDto (campos privados) nunca vaza para o corpo.
        foreach (get_object_vars($dto) as $name => $value) {
            if ($value === null || $value === []) {
                continue;
            }

            $payload[$name] = isset($decimals[$name]) && ! is_array($value)
                ? ($decimals[$name]->normalize($value) ?? $value)
                : self::value($value);
        }

        return $payload;
    }

    private static function value(mixed $value): mixed
    {
        return match (true) {
            $value instanceof PzDto => self::of($value),
            $value instanceof BackedEnum => $value->value,
            $value instanceof UnitEnum => $value->name,
            is_array($value) => array_map(self::value(...), $value),
            default => $value,
        };
    }

    /**
     * @return array<string, FiscalNfseSdkDecimal>
     */
    private static function decimalsOf(PzDto $dto): array
    {
        return self::$decimals[$dto::class] ??= self::scan($dto::class);
    }

    /**
     * @param  class-string  $class
     * @return array<string, FiscalNfseSdkDecimal>
     */
    private static function scan(string $class): array
    {
        $found = [];

        foreach ((new ReflectionClass($class))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            $attribute = $property->getAttributes(FiscalNfseSdkDecimal::class)[0] ?? null;
            if ($attribute !== null) {
                $found[$property->getName()] = $attribute->newInstance();
            }
        }

        return $found;
    }
}
