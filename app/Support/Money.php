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
}
