<?php

namespace App\Domain\Money;

use InvalidArgumentException;

final class AmountInWords
{
    /** @var array<int, string> */
    private const UNITS = [
        0 => 'zero',
        1 => 'um',
        2 => 'dois',
        3 => 'três',
        4 => 'quatro',
        5 => 'cinco',
        6 => 'seis',
        7 => 'sete',
        8 => 'oito',
        9 => 'nove',
        10 => 'dez',
        11 => 'onze',
        12 => 'doze',
        13 => 'treze',
        14 => 'quatorze',
        15 => 'quinze',
        16 => 'dezesseis',
        17 => 'dezessete',
        18 => 'dezoito',
        19 => 'dezenove',
    ];

    /** @var array<int, string> */
    private const TENS = [
        2 => 'vinte',
        3 => 'trinta',
        4 => 'quarenta',
        5 => 'cinquenta',
        6 => 'sessenta',
        7 => 'setenta',
        8 => 'oitenta',
        9 => 'noventa',
    ];

    /** @var array<int, string> */
    private const HUNDREDS = [
        1 => 'cento',
        2 => 'duzentos',
        3 => 'trezentos',
        4 => 'quatrocentos',
        5 => 'quinhentos',
        6 => 'seiscentos',
        7 => 'setecentos',
        8 => 'oitocentos',
        9 => 'novecentos',
    ];

    public static function fromCents(int $cents): string
    {
        if ($cents < 0) {
            throw new InvalidArgumentException('O valor não pode ser negativo.');
        }

        $reais = intdiv($cents, 100);
        $centavos = $cents % 100;

        $parts = [];

        if ($reais > 0) {
            $parts[] = self::integerToWords($reais).' '.($reais === 1 ? 'real' : 'reais');
        }

        if ($centavos > 0) {
            $parts[] = self::integerToWords($centavos).' '.($centavos === 1 ? 'centavo' : 'centavos');
        }

        if ($parts === []) {
            return 'zero reais';
        }

        // "um milhão de reais" / "dois milhões de reais" quando exato.
        if ($reais > 0 && $centavos === 0 && $reais % 1000000 === 0) {
            return self::integerToWords($reais).' de reais';
        }

        // "um milhão de reais e ..." quando há centavos mas reais é milhão exato? ex: 1_000_000_01
        if ($reais > 0 && $centavos > 0 && $reais % 1000000 === 0) {
            return self::integerToWords($reais).' de reais e '.self::integerToWords($centavos).' '.($centavos === 1 ? 'centavo' : 'centavos');
        }

        return implode(' e ', $parts);
    }

    public static function integerToWords(int $number): string
    {
        if ($number < 0 || $number > 999999999) {
            throw new InvalidArgumentException('Valor fora do intervalo suportado.');
        }

        if ($number === 0) {
            return 'zero';
        }

        if ($number === 100) {
            return 'cem';
        }

        $millions = intdiv($number, 1000000);
        $thousands = intdiv($number % 1000000, 1000);
        $rest = $number % 1000;

        $parts = [];

        if ($millions > 0) {
            $parts[] = self::belowThousand($millions).' '.($millions === 1 ? 'milhão' : 'milhões');
        }

        if ($thousands > 0) {
            if ($thousands === 1) {
                $parts[] = 'mil';
            } else {
                $parts[] = self::belowThousand($thousands).' mil';
            }
        }

        if ($rest > 0) {
            $parts[] = self::belowThousand($rest);
        }

        if (count($parts) === 1) {
            return $parts[0];
        }

        // Conjunction rules: "mil e um", "mil e cem"? For thousands+rest, use "e" when rest < 100 or rest is exact hundred.
        $last = array_pop($parts);
        $prefix = implode(' ', $parts);

        $joinWithE = $rest > 0 && ($rest < 100 || $rest % 100 === 0);
        if ($thousands > 0 && $millions === 0 && $rest > 0) {
            return $joinWithE ? $prefix.' e '.$last : $prefix.' '.$last;
        }

        if ($millions > 0 && $thousands === 0 && $rest > 0) {
            return $joinWithE ? $prefix.' e '.$last : $prefix.' '.$last;
        }

        if ($millions > 0 && $thousands > 0 && $rest === 0) {
            return $prefix.' e '.$last;
        }

        if ($millions > 0 && $thousands > 0 && $rest > 0) {
            $thousandPart = ($thousands === 1 ? 'mil' : self::belowThousand($thousands).' mil');
            $millionPart = self::belowThousand($millions).' '.($millions === 1 ? 'milhão' : 'milhões');
            $restPart = self::belowThousand($rest);
            $middle = $joinWithE ? $thousandPart.' e '.$restPart : $thousandPart.' '.$restPart;

            return $millionPart.' '.$middle;
        }

        return $prefix.' '.$last;
    }

    private static function belowThousand(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }

        if ($number === 100) {
            return 'cem';
        }

        $hundreds = intdiv($number, 100);
        $remainder = $number % 100;
        $parts = [];

        if ($hundreds > 0) {
            $parts[] = self::HUNDREDS[$hundreds];
        }

        if ($remainder > 0) {
            $parts[] = self::belowHundred($remainder);
        }

        return implode(' e ', $parts);
    }

    private static function belowHundred(int $number): string
    {
        if ($number < 20) {
            return self::UNITS[$number];
        }

        $ten = intdiv($number, 10);
        $unit = $number % 10;

        if ($unit === 0) {
            return self::TENS[$ten];
        }

        return self::TENS[$ten].' e '.self::UNITS[$unit];
    }
}
