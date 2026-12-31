<?php

namespace App\Modules\DesignSystem;

/**
 * All six concepts under review. A, B and C are the original directions;
 * D, E and F were added in M002.1. None is final.
 */
enum Concept: string
{
    case Timeless = 'timeless';
    case Romantic = 'romantic';
    case Artisan = 'artisan';
    case Royal = 'royal';
    case Minimal = 'minimal';
    case Enchanted = 'enchanted';

    public function direction(): ?Direction
    {
        return Direction::tryFrom($this->value);
    }

    public function letter(): string
    {
        return match ($this) {
            self::Royal => 'D',
            self::Minimal => 'E',
            self::Enchanted => 'F',
            default => $this->original()->letter(),
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Royal => 'Royal Botanical Luxury',
            self::Minimal => 'Modern Minimalist Luxury',
            self::Enchanted => 'Enchanted Floral Boutique',
            default => $this->original()->label(),
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::Royal => 'A palace orangery after dark. Emerald rooms, gold botanical engraving and gifts lit like heirlooms.',
            self::Minimal => 'A quiet gallery. Oversized type, wide margins and a few objects photographed with care.',
            self::Enchanted => 'A garden at first light. Watercolour roses, drifting petals and a small story behind every gift.',
            default => $this->original()->idea(),
        };
    }

    public function typefaces(): string
    {
        return match ($this) {
            self::Royal => 'Bodoni Moda with Jost',
            self::Minimal => 'Instrument Serif with Instrument Sans',
            self::Enchanted => 'Newsreader and Figtree, with Mrs Saint Delafield',
            default => $this->original()->typefaces(),
        };
    }

    /** @return list<string> */
    public function palette(): array
    {
        return match ($this) {
            self::Royal => ['#163D32', '#244D40', '#B89A65', '#F8F3E9', '#242824'],
            self::Minimal => ['#FCFAF7', '#E7DED2', '#A69888', '#252525', '#C5AE87'],
            self::Enchanted => ['#FFF9F2', '#D9A8B5', '#C6B6D8', '#BCA174', '#58374F'],
            default => array_values(array_intersect_key(
                DesignTokens::colours($this->original()),
                array_flip(['page', 'tint', 'accent', 'ornament', 'action']),
            )),
        };
    }

    public function logoName(): string
    {
        return match ($this) {
            self::Royal => 'Laurel Crest',
            self::Minimal => 'Folded Corner',
            self::Enchanted => 'Rose Signature',
            default => $this->original()->suggestedLogo()->label(),
        };
    }

    public function logo(string $part = 'wordmark', string $tone = 'light'): string
    {
        $key = $this->direction()?->suggestedLogo()->value ?? $this->value;

        return asset($part === 'favicon' ? "brand/{$key}-favicon.svg" : "brand/{$key}-{$part}-{$tone}.svg");
    }

    /** @return 'dev.concepts.royal'|'dev.concepts.minimal'|'dev.concepts.enchanted'|'dev.concepts.classic' */
    public function view(): string
    {
        return match ($this) {
            self::Royal => 'dev.concepts.royal',
            self::Minimal => 'dev.concepts.minimal',
            self::Enchanted => 'dev.concepts.enchanted',
            default => 'dev.concepts.classic',
        };
    }

    public function stylesheet(): string
    {
        return $this->direction() === null ? "resources/css/concepts/{$this->value}.css" : 'resources/css/app.css';
    }

    public function next(): self
    {
        $all = self::cases();

        return $all[(self::position($this) + 1) % count($all)];
    }

    public function previous(): self
    {
        $all = self::cases();

        return $all[(self::position($this) + count($all) - 1) % count($all)];
    }

    private static function position(self $concept): int
    {
        return (int) array_search($concept, self::cases(), true);
    }

    private function original(): Direction
    {
        return Direction::from($this->value);
    }
}
