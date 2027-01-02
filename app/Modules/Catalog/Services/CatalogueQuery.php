<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

final class CatalogueQuery
{
    /**
     * @param  array{q?: string, category?: string, occasion?: string, collection?: string, availability?: string, min?: int|null, max?: int|null, sort?: string}  $filters
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginate(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->published()->with(['defaultVariant', 'images', 'primaryImage']);

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('name', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if (($filters['category'] ?? '') !== '') {
            $slug = (string) $filters['category'];
            $query->whereHas('categories', fn (Builder $categories) => $categories->where('slug', $slug)->where('status', CategoryStatus::Active));
        }

        if (($filters['occasion'] ?? '') !== '') {
            $slug = (string) $filters['occasion'];
            $query->whereHas('occasions', fn (Builder $occasions) => $occasions->where('slug', $slug)->where('is_active', true)->where('status', 'active'));
        }

        if (($filters['collection'] ?? '') !== '') {
            $slug = (string) $filters['collection'];
            $query->whereHas('collections', fn (Builder $collections) => $collections->where('slug', $slug)->where('is_active', true)->where('status', 'active'));
        }

        $availability = (string) ($filters['availability'] ?? '');
        if ($availability !== '') {
            $query->whereHas('defaultVariant', function (Builder $variants) use ($availability): void {
                match ($availability) {
                    Availability::SoldOut->value => $variants->where('track_stock', true)->where('made_to_order', false)->where('stock_on_hand', 0),
                    Availability::MadeToOrder->value => $variants->where('made_to_order', true),
                    Availability::LowStock->value => $variants->where('made_to_order', false)->where('track_stock', true)->whereColumn('stock_on_hand', '<=', 'low_stock_threshold')->where('stock_on_hand', '>', 0),
                    default => $variants->where('made_to_order', false)->where(function (Builder $stock): void {
                        $stock->where('track_stock', false)->orWhereColumn('stock_on_hand', '>', 'low_stock_threshold');
                    }),
                };
            });
        }

        if (isset($filters['min'])) {
            $query->whereHas('defaultVariant', fn (Builder $variants) => $variants->where('price_paise', '>=', $filters['min']));
        }

        if (isset($filters['max'])) {
            $query->whereHas('defaultVariant', fn (Builder $variants) => $variants->where('price_paise', '<=', $filters['max']));
        }

        $sort = (string) ($filters['sort'] ?? 'newest');
        $price = ProductVariant::query()
            ->select('price_paise')
            ->whereColumn('product_variants.product_id', 'products.id')
            ->where('is_default', true)
            ->limit(1);

        match ($sort) {
            'price_asc' => $query->orderBy($price),
            'price_desc' => $query->orderByDesc($price),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('created_at')->orderBy('sort_order'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    /** @return Builder<Product> */
    public function published(): Builder
    {
        return Product::query()->published();
    }
}
