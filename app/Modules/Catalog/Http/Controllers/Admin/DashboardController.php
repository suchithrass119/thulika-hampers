<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Content\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $this->authorize('viewAny', Product::class);

        $inStock = Product::query()->whereHas('defaultVariant', function (Builder $query): void {
            $query->where('made_to_order', false)->where(function (Builder $stock): void {
                $stock->where('track_stock', false)->orWhere('stock_on_hand', '>', 0);
            });
        })->count();

        $outOfStock = Product::query()->whereHas('defaultVariant', function (Builder $query): void {
            $query->where('track_stock', true)->where('made_to_order', false)->where('stock_on_hand', 0);
        })->count();

        $lowStock = Product::query()->whereHas('defaultVariant', function (Builder $query): void {
            $query->where('made_to_order', false)
                ->where('track_stock', true)
                ->where('stock_on_hand', '>', 0)
                ->whereColumn('stock_on_hand', '<=', 'low_stock_threshold');
        })->count();

        return view('admin.dashboard', [
            'totalProducts' => Product::query()->count(),
            'activeProducts' => Product::query()->where('status', ProductStatus::Active)->count(),
            'draftProducts' => Product::query()->where('status', ProductStatus::Draft)->count(),
            'archivedProducts' => Product::query()->where('status', ProductStatus::Archived)->count(),
            'totalCategories' => Category::query()->where('status', '!=', CategoryStatus::Archived)->count(),
            'totalOccasions' => Occasion::query()->where('status', '!=', RecordStatus::Archived)->count(),
            'totalCollections' => Collection::query()->where('status', '!=', RecordStatus::Archived)->count(),
            'inStockProducts' => $inStock,
            'outOfStockProducts' => $outOfStock,
            'lowStockProducts' => $lowStock,
            'demoProducts' => Product::query()->where('is_demo', true)->count(),
            'recentProducts' => Product::query()->with('defaultVariant')->latest('id')->limit(6)->get(),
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
        ]);
    }
}
