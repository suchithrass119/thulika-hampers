<?php

namespace App\Modules\DesignSystem;

/** Provisional logo concepts. None is final. */
enum Logo: string
{
    case Brush = 'brush';
    case Ribbon = 'ribbon';
    case Note = 'note';

    public function label(): string
    {
        return match ($this) {
            self::Brush => 'Brushstroke',
            self::Ribbon => 'Ribbon Bow',
            self::Note => 'Gift Note',
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::Brush => 'Thulika means a painter’s brush. The T is painted in two strokes, with a dry edge of gold.',
            self::Ribbon => 'A tied bow that is also a T: the loops are its bar and the falling ribbon is its stem.',
            self::Note => 'A signature on a gift card, sealed with a sprig the way a letter is sealed with wax.',
        };
    }
}
