<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Http\Requests\AdminIndexRequest;
use App\Modules\Catalog\Http\Requests\ProductImageOrderRequest;
use App\Modules\Catalog\Http\Requests\ProductImageRequest;
use App\Modules\Catalog\Http\Requests\ProductRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Catalog\Services\ProductWriter;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

final class ProductController extends Controller
{
    public function index(AdminIndexRequest $request): View
    {
        $this->authorize('viewAny', Product::class);

        $query = Product::query()->with(['defaultVariant', 'primaryImage']);
        $search = $request->search();

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like): void {
                $inner->where('name', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhereHas('defaultVariant', fn (Builder $variants) => $variants->where('sku', 'like', $like));
            });
        }

        if ($request->filter('status') !== '') {
            $query->where('status', $request->filter('status'));
        }

        if ($request->filter('category') !== '') {
            $slug = $request->filter('category');
            $query->whereHas('categories', fn (Builder $categories) => $categories->where('slug', $slug));
        }

        if ($request->filter('occasion') !== '') {
            $slug = $request->filter('occasion');
            $query->whereHas('occasions', fn (Builder $occasions) => $occasions->where('slug', $slug));
        }

        if ($request->filter('collection') !== '') {
            $slug = $request->filter('collection');
            $query->whereHas('collections', fn (Builder $collections) => $collections->where('slug', $slug));
        }

        $availability = $request->filter('availability');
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

        $price = ProductVariant::query()
            ->select('price_paise')
            ->whereColumn('product_variants.product_id', 'products.id')
            ->where('is_default', true)
            ->limit(1);
        $stock = ProductVariant::query()
            ->select('stock_on_hand')
            ->whereColumn('product_variants.product_id', 'products.id')
            ->where('is_default', true)
            ->limit(1);

        match ($request->sort('order')) {
            'name' => $query->orderBy('name'),
            'newest' => $query->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at'),
            'price_asc' => $query->orderBy($price),
            'price_desc' => $query->orderByDesc($price),
            'stock_asc' => $query->orderBy($stock),
            'stock_desc' => $query->orderByDesc($stock),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        $products = $query->paginate($request->perPage())->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'filters' => $request->queryValues(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'occasions' => Occasion::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'collections' => Collection::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'statuses' => ProductStatus::cases(),
            'availabilities' => Availability::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('admin.products.form', $this->formData(new Product));
    }

    public function store(ProductRequest $request, ProductWriter $writer): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);
        $product = $writer->save(null, $request->validated(), $user);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function show(Product $product): View
    {
        $this->authorize('view', $product);
        $product->load(['defaultVariant', 'images', 'categories', 'occasions', 'collections']);

        return view('admin.products.show', ['product' => $product]);
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);
        $product->load(['defaultVariant', 'images', 'categories', 'occasions', 'collections']);

        return view('admin.products.form', $this->formData($product));
    }

    public function update(ProductRequest $request, Product $product, ProductWriter $writer): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null, 403);
        $writer->save($product, $request->validated(), $user);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function archive(Request $request, Product $product, ProductWriter $writer): RedirectResponse
    {
        $this->authorize('archive', $product);
        $user = $request->user();
        abort_unless($user !== null, 403);
        $writer->archive($product, $user);

        return redirect()->route('admin.products.index')->with('status', 'Product archived.');
    }

    public function restore(Request $request, Product $product, ProductWriter $writer): RedirectResponse
    {
        $this->authorize('restore', $product);
        $user = $request->user();
        abort_unless($user !== null, 403);
        $writer->restore($product, $user);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product restored as a draft.');
    }

    public function storeImage(ProductImageRequest $request, Product $product, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $alt = (string) $request->validated('alt_text');
        /** @var list<UploadedFile> $files */
        $files = [];

        if ($request->hasFile('image')) {
            $files[] = $request->file('image');
        }

        $uploaded = $request->file('images', []);
        if (is_array($uploaded)) {
            foreach ($uploaded as $file) {
                $files[] = $file;
            }
        }

        foreach ($files as $file) {
            $images->storeForProduct($product, $file, $alt);
        }

        $audit->record($request->user(), 'product.image_uploaded', $product);

        return back()->with('status', count($files) === 1 ? 'Image saved.' : 'Images saved.');
    }

    public function reorderImages(ProductImageOrderRequest $request, Product $product, AuditLogger $audit): RedirectResponse
    {
        $order = $request->validated('order');
        $owned = $product->images()->pluck('id')->all();
        $ids = array_map('intval', array_keys($order));

        if (array_diff($ids, $owned) !== [] || array_diff($owned, $ids) !== []) {
            abort(404);
        }

        asort($order, SORT_NUMERIC);
        $position = 0;
        foreach (array_keys($order) as $id) {
            ProductImage::query()->whereKey((int) $id)->where('product_id', $product->id)->update(['sort_order' => $position]);
            $position++;
        }

        $audit->record($request->user(), 'product.images_reordered', $product);

        return back()->with('status', 'Image order saved.');
    }

    public function destroyImage(Request $request, Product $product, ProductImage $image, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $product);
        abort_unless($image->product_id === $product->id, 404);
        $images->delete($image);
        $audit->record($request->user(), 'product.image_deleted', $product);

        return back()->with('status', 'Image removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'occasions' => Occasion::query()->orderBy('name')->get(),
            'collections' => Collection::query()->orderBy('name')->get(),
        ];
    }
}
