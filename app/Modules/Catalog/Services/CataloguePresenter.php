<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Catalog\ViewModels\ProductCard;

final class CataloguePresenter
{
    public function productCard(Product $product): ProductCard
    {
        $variant = $product->defaultVariant;
        $image = $product->primaryImage;
        $second = $product->images->skip(1)->first() ?? $image;
        $price = $variant === null ? 0 : $variant->price_paise;
        $compare = $variant?->compare_at_paise;
        $badge = null;

        if ($product->is_demo) {
            $badge = 'Sample';
        } elseif ($product->is_featured) {
            $badge = 'Featured';
        } elseif ($compare !== null && $compare > $price) {
            $badge = 'Offer';
        }

        return new ProductCard(
            slug: $product->slug,
            name: $product->name,
            summary: (string) $product->summary,
            pricePaise: $price,
            availability: $variant?->availability() ?? Availability::SoldOut,
            image: $image === null ? 'product-midnight' : 'product-midnight',
            imageAlt: $image === null ? $product->name : $image->alt_text,
            detailImage: $image === null ? 'product-midnight-detail' : 'product-midnight-detail',
            previousPricePaise: $compare !== null && $compare > $price ? $compare : null,
            badge: $badge,
            imageUrl: $image?->url('card'),
            detailImageUrl: $second?->url('card') ?? $image?->url('card'),
            href: route('shop.show', $product->slug),
            demo: $product->is_demo,
            customizable: $product->is_customizable,
        );
    }

    public function occasionCard(Occasion $occasion): OccasionCard
    {
        $image = $occasion->primaryImage;

        return new OccasionCard(
            slug: $occasion->slug,
            name: $occasion->name,
            line: (string) $occasion->tagline,
            image: $occasion->image_key ?: 'occasion-birthday',
            imageAlt: $occasion->image_alt ?: $occasion->name,
            imageUrl: $image?->url('card'),
            href: route('shop.index', ['occasion' => $occasion->slug]),
        );
    }

    public function collectionCard(Collection $collection): OccasionCard
    {
        $image = $collection->primaryImage;

        return new OccasionCard(
            slug: $collection->slug,
            name: $collection->name,
            line: (string) $collection->tagline,
            image: $collection->image_key ?: 'occasion-birthday',
            imageAlt: $collection->image_alt ?: $collection->name,
            imageUrl: $image?->url('card'),
            href: route('shop.index', ['collection' => $collection->slug]),
        );
    }

    public function categoryCard(Category $category): OccasionCard
    {
        $image = $category->primaryImage;

        return new OccasionCard(
            slug: $category->slug,
            name: $category->name,
            line: (string) $category->description,
            image: $category->image_key ?: 'occasion-birthday',
            imageAlt: $category->image_alt ?: $category->name,
            imageUrl: $image?->url('card'),
            href: route('shop.index', ['category' => $category->slug]),
        );
    }
}
