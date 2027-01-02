<?php

namespace App\Modules\Catalog\ViewModels;

use App\Modules\Catalog\Enums\Availability;
use App\Support\Money;
use App\Support\StorefrontImage;

final readonly class ProductCard
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $summary,
        public int $pricePaise,
        public Availability $availability,
        public string $image,
        public string $imageAlt,
        public string $detailImage,
        public ?int $previousPricePaise = null,
        public ?string $badge = null,
        public ?string $imageUrl = null,
        public ?string $detailImageUrl = null,
        public ?string $href = null,
        public bool $demo = false,
        public bool $customizable = false,
    ) {}

    /**
     * What the browser needs to preview the bag. Display only: the server
     * always calculates the real price.
     *
     * @return array{slug: string, name: string, price: int, image: string, available: bool}
     */
    public function forBrowser(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'price' => $this->pricePaise,
            'image' => $this->imageUrl ?? StorefrontImage::find($this->image)->url(480),
            'available' => $this->availability->canBeOrdered(),
        ];
    }

    public function price(): string
    {
        return Money::format($this->pricePaise);
    }

    public function previousPrice(): ?string
    {
        return $this->previousPricePaise === null ? null : Money::format($this->previousPricePaise);
    }

    public function url(): string
    {
        return $this->href ?? '#'.$this->slug;
    }
}
