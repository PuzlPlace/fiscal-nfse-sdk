<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support\Attributes;

use Attribute;
use Puzl\PzDto\Contracts\ValidationRule;

/**
 * Tamanho do texto como ele vai para o XML: caracteres de controle (quebra de linha, tab)
 * viram espaço, espaços repetidos viram um e as pontas são aparadas — a mesma limpeza que a
 * API aplica em `x_just` e `x_correcao` antes de contar.
 *
 * Sem isto, "Cliente    desistiu" (com espaços) passaria aqui e voltaria 422 da API.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class FiscalNfseSdkCleanTextLength implements ValidationRule
{
    public function __construct(
        public readonly int $min,
        public readonly int $max,
    ) {
    }

    public function validate(mixed $value, mixed $raw, string $field): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $length = mb_strlen(self::clean($value));

        if ($length < $this->min || $length > $this->max) {
            return sprintf(
                'O campo %s deve ter entre %d e %d caracteres, sem contar quebras de linha e espaços repetidos.',
                $field,
                $this->min,
                $this->max,
            );
        }

        return null;
    }

    public static function clean(string $text): string
    {
        $withoutControl = (string) preg_replace('/[\x00-\x1F\x7F]/u', ' ', $text);

        return trim((string) preg_replace('/ {2,}/', ' ', $withoutControl));
    }
}
