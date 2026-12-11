<?php

namespace App\Support;

use Illuminate\Support\Number;

/**
 * Amounts are stored as integer cents; this formats them for people.
 */
class Money
{
    public static function format(?int $cents): string
    {
        return Number::currency(($cents ?? 0) / 100, in: 'EUR', locale: 'nl');
    }

    public static function toDecimalString(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    public static function fromDecimal(float|int|string|null $amount): ?int
    {
        if ($amount === null || $amount === '') {
            return null;
        }

        return (int) round(((float) str_replace(',', '.', (string) $amount)) * 100);
    }

    /**
     * VAT contained in a price that includes VAT.
     */
    public static function vatIncluded(int $cents, int $vatRate): int
    {
        return (int) round($cents - ($cents / (1 + $vatRate / 100)));
    }
}
