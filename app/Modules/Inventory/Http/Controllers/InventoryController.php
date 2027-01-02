<?php

namespace App\Modules\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Http\Requests\AdminIndexRequest;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Content\Services\AuditLogger;
use App\Modules\Inventory\Http\Requests\StockAdjustmentRequest;
use App\Modules\Inventory\Services\InventoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use InvalidArgumentException;

final class InventoryController extends Controller
{
    public function index(AdminIndexRequest $request): View
    {
        $this->authorize('viewAny', ProductVariant::class);

        $query = ProductVariant::query()
            ->where('is_default', true)
            ->with(['product']);

        $search = $request->search();
        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('sku', 'like', $like)
                    ->orWhereHas('product', fn (Builder $products) => $products->where('name', 'like', $like));
            });
        }

        $availability = $request->filter('availability');
        if ($availability !== '') {
            match ($availability) {
                Availability::SoldOut->value => $query->where('track_stock', true)->where('made_to_order', false)->where('stock_on_hand', 0),
                Availability::MadeToOrder->value => $query->where('made_to_order', true),
                Availability::LowStock->value => $query->where('made_to_order', false)->where('track_stock', true)->whereColumn('stock_on_hand', '<=', 'low_stock_threshold')->where('stock_on_hand', '>', 0),
                default => $query->where('made_to_order', false)->where(function (Builder $stock): void {
                    $stock->where('track_stock', false)->orWhereColumn('stock_on_hand', '>', 'low_stock_threshold');
                }),
            };
        }

        match ($request->sort('name')) {
            'stock_asc' => $query->orderBy('stock_on_hand'),
            'stock_desc' => $query->orderByDesc('stock_on_hand'),
            'newest' => $query->orderByDesc('updated_at'),
            default => $query->orderBy('sku'),
        };

        return view('admin.inventory.index', [
            'variants' => $query->paginate($request->perPage())->withQueryString(),
            'filters' => $request->queryValues(),
            'availabilities' => Availability::cases(),
        ]);
    }

    public function show(ProductVariant $variant): View
    {
        $this->authorize('view', $variant);
        $variant->load(['product', 'stockMovements' => fn ($query) => $query->with('user')->latest('id')->limit(50)]);

        return view('admin.inventory.show', ['variant' => $variant]);
    }

    public function adjust(StockAdjustmentRequest $request, ProductVariant $variant, InventoryService $inventory, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        try {
            $updated = $inventory->setStock(
                $variant,
                (int) $request->validated('stock'),
                $user,
                (string) $request->validated('reason'),
                $request->validated('note'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['stock' => $exception->getMessage()]);
        }

        $updated->loadMissing('product');

        $audit->record($user, 'inventory.adjusted', $updated, [
            'name' => $updated->product?->name,
            'sku' => $updated->sku,
            'stock' => $updated->stock_on_hand,
            'reason' => $request->validated('reason'),
        ]);

        return redirect()->route('admin.inventory.show', $updated)->with('status', 'Stock updated.');
    }
}
