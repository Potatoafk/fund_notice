<?php

namespace App\Support;

use NumberFormatter;
use RuntimeException;

class Amount
{
    public static function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function fromCents(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function formatted(string $amount): string
    {
        $cents = self::toCents($amount);

        return number_format(intdiv($cents, 100)).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function inWords(string $amount): string
    {
        $cents = self::toCents($amount);
        $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
        $pesoAmount = intdiv($cents, 100);
        $pesos = $formatter->format($pesoAmount);
        $centavos = $cents % 100;
        $centavoWords = $centavos > 0 ? $formatter->format($centavos) : null;

        if ($pesos === false || $centavoWords === false) {
            throw new RuntimeException('Unable to format the notice amount in words.');
        }

        $words = $pesos.($pesoAmount === 1 ? ' peso' : ' pesos');
        if ($centavoWords !== null) {
            $words .= ' and '.$centavoWords.($centavos === 1 ? ' centavo' : ' centavos');
        }

        return mb_convert_case($words.' only', MB_CASE_TITLE, 'UTF-8');
    }
}
