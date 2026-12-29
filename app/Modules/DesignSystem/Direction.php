<?php

namespace App\Modules\DesignSystem;

/** The three visual directions under review. One is chosen at the end of M002. */
enum Direction: string
{
    case Timeless = 'timeless';
    case Romantic = 'romantic';
    case Artisan = 'artisan';

    public function label(): string
    {
        return match ($this) {
            self::Timeless => 'Timeless Luxury',
            self::Romantic => 'Romantic Boutique',
            self::Artisan => 'Contemporary Artisan',
        };
    }

    public function letter(): string
    {
        return match ($this) {
            self::Timeless => 'A',
            self::Romantic => 'B',
            self::Artisan => 'C',
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::Timeless => 'A stationer’s calm. Ivory paper, deep burgundy, fine gold rules and large editorial headlines.',
            self::Romantic => 'A florist’s window. Soft cream, dusty rose, arches, satin ribbon and a line of handwriting.',
            self::Artisan => 'A maker’s table. Sage, warm ivory and charcoal, brush marks and paper with a visible grain.',
        };
    }

    /** Typefaces in the order: headings, product names, text, accent. */
    public function typefaces(): string
    {
        return match ($this) {
            self::Timeless => 'Playfair Display with Manrope',
            self::Romantic => 'Cormorant Garamond, Playfair Display and Manrope, with Allura',
            self::Artisan => 'Fraunces with DM Sans',
        };
    }

    /** The logo concept shown first. Any concept can be combined with any direction. */
    public function suggestedLogo(): Logo
    {
        return match ($this) {
            self::Timeless => Logo::Brush,
            self::Romantic => Logo::Ribbon,
            self::Artisan => Logo::Note,
        };
    }
}
