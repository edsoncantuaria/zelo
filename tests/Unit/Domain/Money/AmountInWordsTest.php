<?php

namespace Tests\Unit\Domain\Money;

use App\Domain\Money\AmountInWords;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AmountInWordsTest extends TestCase
{
    #[DataProvider('cases')]
    public function test_converte_centavos_para_extenso(int $cents, string $expected): void
    {
        $this->assertSame($expected, AmountInWords::fromCents($cents));
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function cases(): array
    {
        return [
            'zero' => [0, 'zero reais'],
            'um real' => [100, 'um real'],
            'vinte e um reais' => [2100, 'vinte e um reais'],
            'cento e um reais' => [10100, 'cento e um reais'],
            'mil reais' => [100000, 'mil reais'],
            'mil e um reais' => [100100, 'mil e um reais'],
            'dois mil e quinhentos com cinquenta centavos' => [250050, 'dois mil e quinhentos reais e cinquenta centavos'],
            'um milhao e um centavo' => [100000001, 'um milhão de reais e um centavo'],
            'um centavo' => [1, 'um centavo'],
            'cinquenta centavos' => [50, 'cinquenta centavos'],
            'cem reais' => [10000, 'cem reais'],
            'dois milhoes exatos' => [200000000, 'dois milhões de reais'],
        ];
    }

    public function test_rejeita_valor_negativo(): void
    {
        $this->expectException(InvalidArgumentException::class);
        AmountInWords::fromCents(-1);
    }
}
