<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Support\Attributes;

use Attribute;
use Puzl\PzDto\Contracts\ValidationRule;

/**
 * CNPJ (inclusive o alfanumérico, NT 2025.001) ou CPF, só os caracteres, com o dígito
 * verificador conferido — a mesma conta do `CnpjCpfRule` da API.
 *
 * Sem máscara: o valor vai literal para o XML. `12.345.678/0001-95` é recusado; mande
 * `12345678000195`.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class FiscalNfseSdkCnpjCpf implements ValidationRule
{
    public function validate(mixed $value, mixed $raw, string $field): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value) && self::isValid($value)) {
            return null;
        }

        return sprintf('O campo %s não é um CNPJ ou CPF válido (só os caracteres, sem máscara).', $field);
    }

    public static function isValid(string $value): bool
    {
        if (preg_match('/^[0-9]{11}$/', $value) === 1) {
            return self::isValidCpf($value);
        }

        if (preg_match('/^[0-9A-Z]{12}[0-9]{2}$/', $value) === 1) {
            return self::isValidCnpj($value);
        }

        return false;
    }

    private static function isValidCpf(string $cpf): bool
    {
        // Sequências repetidas passam no módulo 11, mas não existem.
        if (preg_match('/^(\d)\1{10}$/', $cpf) === 1) {
            return false;
        }

        for ($length = 9; $length < 11; $length++) {
            $sum = 0;
            for ($position = 0; $position < $length; $position++) {
                $sum += (int) $cpf[$position] * ($length + 1 - $position);
            }

            if (($sum * 10) % 11 % 10 !== (int) $cpf[$length]) {
                return false;
            }
        }

        return true;
    }

    private static function isValidCnpj(string $cnpj): bool
    {
        if (preg_match('/^(\d)\1{13}$/', $cnpj) === 1) {
            return false;
        }

        return self::cnpjCheckDigit(substr($cnpj, 0, 12)) === (int) $cnpj[12]
            && self::cnpjCheckDigit(substr($cnpj, 0, 13)) === (int) $cnpj[13];
    }

    /**
     * Pesos 2..9 da direita para a esquerda, módulo 11. O valor de cada caractere é o código
     * ASCII menos 48 — o que, para dígitos, é o próprio dígito e cobre o CNPJ alfanumérico.
     */
    private static function cnpjCheckDigit(string $base): int
    {
        $sum = 0;
        $weight = 2;

        for ($position = strlen($base) - 1; $position >= 0; $position--) {
            $sum += (ord($base[$position]) - 48) * $weight;
            $weight = $weight === 9 ? 2 : $weight + 1;
        }

        $remainder = $sum % 11;

        return $remainder < 2 ? 0 : 11 - $remainder;
    }
}
