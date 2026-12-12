<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support\Attributes;

use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\PzDto\Contracts\ContextualValidationRule;

/**
 * O campo só pode vir preenchido quando `$other` tem o valor `$value` (o `prohibited_unless` da
 * API). Com `$other` ausente, não decide nada: na atualização parcial quem confere é a API, que
 * conhece o cadastro inteiro.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class FiscalNfseSdkProhibitedUnless implements ContextualValidationRule
{
    public function __construct(
        public readonly string $other,
        public readonly string|int $value,
    ) {
    }

    public function validate(mixed $value, mixed $raw, string $field, array $input): ?string
    {
        $otherValue = $input[$this->other] ?? null;
        if ($otherValue instanceof \BackedEnum) {
            $otherValue = $otherValue->value;
        }

        if ($otherValue === null || (string) $otherValue === (string) $this->value || PzRequired::isMissing($raw)) {
            return null;
        }

        return sprintf('O campo %s só pode ser informado quando %s for %s.', $field, $this->other, $this->value);
    }
}
