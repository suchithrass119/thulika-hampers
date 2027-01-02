<?php

namespace App\Modules\Catalog\ViewModels;

final readonly class OccasionCard
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $line,
        public string $image,
        public string $imageAlt,
        public ?string $imageUrl = null,
        public ?string $href = null,
    ) {}

    public function url(): string
    {
        return $this->href ?? '#'.$this->slug;
    }
}
