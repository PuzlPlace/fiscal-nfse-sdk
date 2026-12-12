<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support\Attributes;

use Attribute;
use Puzl\PzDto\Contracts\ValidationRule;

/**
 * Decimal no formato da API: string com até `$integers` dígitos inteiros e até `$scale` casas
 * (`decimal(15,2)` → `^\d{1,13}(\.\d{1,2})?$`). Sem sinal, salvo `signed: true` (o ajuste da
 * base do IBS/CBS no comércio exterior pode ser negativo: `^-?\d{1,13}(\.\d{1,2})?$`).
 *
 * O campo aceita `int`, `float` ou `string`, para o integrador mandar o valor como o ERP o
 * tem. A regra:
 *
 * - string: precisa casar com o formato exatamente (sem vírgula, sem sinal, sem espaço);
 * - int: vale se couber nos dígitos;
 * - float: vale se não tiver mais casas do que a escala. A sobra de ponto flutuante
 *   (`0.1 + 0.2`) é tolerada; `1.234` num campo de 2 casas é recusado — arredondar valor
 *   fiscal em silêncio não é papel do SDK.
 *
 * Na serialização (`normalize()`), o valor sai como string: int e float na forma mínima
 * (`150.50` → `"150.5"`), string como veio (só aparada).
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class FiscalNfseSdkDecimal implements ValidationRule
{
    public function __construct(
        public readonly int $integers,
        public readonly int $scale,
        public readonly int|float|null $min = null,
        public readonly int|float|null $max = null,
        public readonly bool $signed = false,
    ) {
    }

    public function validate(mixed $value, mixed $raw, string $field): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = $this->normalize($value);

        if ($normalized === null) {
            return sprintf(
                'O campo %s deve ser um decimal%s com até %d dígitos inteiros e %d casas decimais (ex.: "1500.%s").',
                $field,
                $this->signed ? '' : ' não negativo',
                $this->integers,
                $this->scale,
                str_repeat('0', $this->scale),
            );
        }

        if ($this->min !== null && (float) $normalized < $this->min) {
            return sprintf('O campo %s deve ser no mínimo %s.', $field, $this->min);
        }

        if ($this->max !== null && (float) $normalized > $this->max) {
            return sprintf('O campo %s deve ser no máximo %s.', $field, $this->max);
        }

        return null;
    }

    /**
     * O valor no formato da API, ou `null` quando ele não cabe no formato.
     */
    public function normalize(mixed $value): ?string
    {
        $text = match (true) {
            is_int($value) => (string) $value,
            is_float($value) => $this->fromFloat($value),
            is_string($value) => trim($value),
            default => null,
        };

        if ($text === null || preg_match($this->pattern(), $text) !== 1) {
            return null;
        }

        return $text;
    }

    private function fromFloat(float $value): ?string
    {
        if (! is_finite($value)) {
            return null;
        }

        $rounded = round($value, $this->scale);

        // Mais casas do que a escala de verdade (não só ruído binário): recusa.
        if (abs($rounded - $value) > 1e-9 * max(1.0, abs($value))) {
            return null;
        }

        // sprintf, nao number_format: no PHP 8.4 o round/number_format de 519540.8 em 10 casas da 519540.8000000001.
        $text = sprintf('%.'.$this->scale.'F', $value);

        return str_contains($text, '.') ? rtrim(rtrim($text, '0'), '.') : $text;
    }

    private function pattern(): string
    {
        return sprintf('/^%s\d{1,%d}(\.\d{1,%d})?$/', $this->signed ? '-?' : '', $this->integers, $this->scale);
    }
}
