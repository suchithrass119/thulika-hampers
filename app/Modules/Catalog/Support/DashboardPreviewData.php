<?php

namespace App\Modules\Catalog\Support;

use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Content\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection as SupportCollection;

final class DashboardPreviewData
{
    /**
     * @return array<string, mixed>
     */
    public function gather(): array
    {
        $inStock = $this->stockQuery(fn (Builder $query): Builder => $query->where('made_to_order', false)->where(function (Builder $stock): void {
            $stock->where('track_stock', false)->orWhere('stock_on_hand', '>', 0);
        }))->count();

        $outOfStock = $this->stockQuery(fn (Builder $query): Builder => $query->where('track_stock', true)->where('made_to_order', false)->where('stock_on_hand', 0))->count();

        $lowStock = $this->stockQuery(fn (Builder $query): Builder => $query->where('made_to_order', false)
            ->where('track_stock', true)
            ->where('stock_on_hand', '>', 0)
            ->whereColumn('stock_on_hand', '<=', 'low_stock_threshold'))->count();

        $madeToOrder = $this->stockQuery(fn (Builder $query): Builder => $query->where('made_to_order', true))->count();

        $totalProducts = Product::query()->count();
        $activeProducts = Product::query()->where('status', ProductStatus::Active)->count();
        $draftProducts = Product::query()->where('status', ProductStatus::Draft)->count();
        $archivedProducts = Product::query()->where('status', ProductStatus::Archived)->count();

        return [
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'draftProducts' => $draftProducts,
            'archivedProducts' => $archivedProducts,
            'totalCategories' => Category::query()->where('status', '!=', CategoryStatus::Archived)->count(),
            'totalOccasions' => Occasion::query()->where('status', '!=', RecordStatus::Archived)->count(),
            'totalCollections' => Collection::query()->where('status', '!=', RecordStatus::Archived)->count(),
            'inStockProducts' => $inStock,
            'outOfStockProducts' => $outOfStock,
            'lowStockProducts' => $lowStock,
            'madeToOrderProducts' => $madeToOrder,
            'demoProducts' => Product::query()->where('is_demo', true)->count(),
            'featuredCount' => Product::query()->where('is_featured', true)->where('status', ProductStatus::Active)->count(),
            'recentProducts' => Product::query()->with(['defaultVariant', 'primaryImage'])->latest('id')->limit(6)->get(),
            'recentlyUpdated' => Product::query()->with(['defaultVariant', 'primaryImage'])->latest('updated_at')->limit(6)->get(),
            'featuredProducts' => Product::query()->with(['defaultVariant', 'primaryImage'])->where('is_featured', true)->latest('id')->limit(4)->get(),
            'inventoryRows' => Product::query()->with('defaultVariant')->orderBy('name')->limit(12)->get(),
            'inStockItems' => $this->stockQuery(fn (Builder $query): Builder => $query->where('made_to_order', false)->where(function (Builder $stock): void {
                $stock->where('track_stock', false)->orWhere('stock_on_hand', '>', 0);
            }))->with('defaultVariant')->orderBy('name')->limit(6)->get(),
            'soldOutItems' => $this->stockQuery(fn (Builder $query): Builder => $query->where('track_stock', true)->where('made_to_order', false)->where('stock_on_hand', 0))->with('defaultVariant')->orderBy('name')->limit(6)->get(),
            'lowStockItems' => Product::query()
                ->with('defaultVariant')
                ->whereHas('defaultVariant', function (Builder $query): void {
                    $query->where('made_to_order', false)
                        ->where('track_stock', true)
                        ->where('stock_on_hand', '>', 0)
                        ->whereColumn('stock_on_hand', '<=', 'low_stock_threshold');
                })
                ->orderBy('name')
                ->limit(6)
                ->get(),
            'categories' => Category::query()
                ->whereNull('parent_id')
                ->where('status', '!=', CategoryStatus::Archived)
                ->withCount('products')
                ->orderBy('sort_order')
                ->limit(8)
                ->get(),
            'collections' => Collection::query()
                ->where('status', '!=', RecordStatus::Archived)
                ->withCount('products')
                ->orderBy('sort_order')
                ->limit(6)
                ->get(),
            'recentActivity' => AuditLog::query()
                ->whereIn('action', [
                    'product.created', 'product.updated', 'product.archived', 'product.restored',
                    'category.created', 'category.updated', 'category.archived', 'category.restored',
                    'occasion.created', 'occasion.updated', 'occasion.archived', 'occasion.restored',
                    'collection.created', 'collection.updated', 'collection.archived', 'collection.restored',
                    'inventory.adjusted',
                ])
                ->latest('id')
                ->limit(8)
                ->get(),
            'statusShare' => $this->shares([
                'Active' => $activeProducts,
                'Draft' => $draftProducts,
                'Archived' => $archivedProducts,
            ], $totalProducts),
            'stockShare' => $this->shares([
                'In stock' => $inStock,
                'Low stock' => $lowStock,
                'Sold out' => $outOfStock,
                'Made to order' => $madeToOrder,
            ], max(1, $inStock + $lowStock + $outOfStock + $madeToOrder)),
        ];
    }

    /**
     * @param  \Closure(Builder<ProductVariant>): mixed  $constraint
     * @return Builder<Product>
     */
    private function stockQuery(\Closure $constraint): Builder
    {
        return Product::query()->whereHas('defaultVariant', $constraint);
    }

    /**
     * @param  array<string, int>  $counts
     * @return SupportCollection<int, array{label: string, count: int, percent: int}>
     */
    private function shares(array $counts, int $total): SupportCollection
    {
        $safeTotal = max(1, $total);

        return collect($counts)->map(fn (int $count, string $label): array => [
            'label' => $label,
            'count' => $count,
            'percent' => (int) round(($count / $safeTotal) * 100),
        ])->values();
    }
}
