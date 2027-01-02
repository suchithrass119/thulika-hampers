<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    /** Formats paise as rupees with Indian digit grouping, e.g. 12345600 becomes ₹1,23,456. */
    public static function format(int $paise): string
    {
        if ($paise < 0) {
            throw new InvalidArgumentException('Prices cannot be negative.');
        }

        $rupees = (string) intdiv($paise, 100);
        $grouped = preg_replace('/(?<=\d)(?=(\d{2})+\d{3}$)/', ',', $rupees);
        $grouped = preg_replace('/(?<=\d)(?=\d{3}$)/', ',', (string) $grouped);
        $remainder = $paise % 100;

        return '₹'.$grouped.($remainder > 0 ? sprintf('.%02d', $remainder) : '');
    }

    /**
     * Converts a rupee amount such as "3450" or "3450.50" to paise.
     * Floating-point arithmetic is never used.
     */
    public static function rupeesToPaise(string $amount): int
    {
        $amount = trim($amount);

        if (! preg_match('/^\d{1,7}(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException('Enter a price in rupees, with at most two decimal places.');
        }

        [$rupees, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $rupees * 100) + (int) str_pad($fraction, 2, '0');
    }

    public static function paiseToRupeesInput(int $paise): string
    {
        if ($paise < 0) {
            throw new InvalidArgumentException('Prices cannot be negative.');
        }

        $rupees = intdiv($paise, 100);
        $remainder = $paise % 100;

        return $remainder === 0 ? (string) $rupees : sprintf('%d.%02d', $rupees, $remainder);
    }
}
