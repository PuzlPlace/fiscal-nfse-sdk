<?php

declare(strict_types=1);

namespace Puzl\FiscalNfseSdk\Tests\Unit\Support;

use Puzl\FiscalNfseSdk\Support\Attributes\FiscalNfseSdkDecimal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FiscalNfseSdkDecimalTest extends TestCase
{
    /**
     * @return array<string, array{mixed, ?string}>
     */
    public static function values(): array
    {
        return [
            'int' => [150, '150'],
            'zero' => [0, '0'],
            'float' => [150.5, '150.5'],
            'float com zeros' => [150.50, '150.5'],
            'float binário' => [0.1 + 0.2, '0.3'],
            'string' => ['1500.00', '1500.00'],
            'string com espaços' => [' 10.5 ', '10.5'],
            'casas demais (float)' => [1.234, null],
            'casas demais (string)' => ['1.234', null],
            'negativo' => [-1, null],
            'vírgula' => ['10,5', null],
            'inteiros demais' => [12345678901234, null],
            'infinito' => [INF, null],
            'texto' => ['abc', null],
            'bool' => [true, null],
        ];
    }

    #[DataProvider('values')]
    public function test_normalize(mixed $value, ?string $expected): void
    {
        self::assertSame($expected, (new FiscalNfseSdkDecimal(13, 2))->normalize($value));
    }

    public function test_normalize_ten_places_without_binary_noise(): void
    {
        self::assertSame('519540.8', (new FiscalNfseSdkDecimal(11, 10))->normalize(519540.8));
    }

    public function test_validate_accepts_null(): void
    {
        self::assertNull((new FiscalNfseSdkDecimal(13, 2))->validate(null, null, 'v_prod'));
    }

    public function test_validate_reports_format_with_example(): void
    {
        $message = (new FiscalNfseSdkDecimal(13, 2))->validate('1,5', '1,5', 'v_prod');

        self::assertNotNull($message);
        self::assertStringContainsString('v_prod', $message);
        self::assertStringContainsString('"1500.00"', $message);
    }

    public function test_validate_applies_min_and_max(): void
    {
        $rule = new FiscalNfseSdkDecimal(3, 4, min: 0.0001, max: 100);

        self::assertNull($rule->validate('100', '100', 'p'));
        self::assertNotNull($rule->validate('100.0001', '100.0001', 'p'));
        self::assertNotNull($rule->validate(0, 0, 'p'));
    }
}
