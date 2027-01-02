<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Http\Requests\ProductImageRequest;
use App\Modules\Catalog\Http\Requests\ProductRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Catalog\Services\ProductWriter;
use App\Modules\Content\Services\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::query()
            ->with(['defaultVariant', 'primaryImage'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.products.index', ['products' => $products]);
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

    public function storeImage(ProductImageRequest $request, Product $product, ImageService $images, AuditLogger $audit): RedirectResponse
    {
        $images->storeForProduct($product, $request->file('image'), (string) $request->validated('alt_text'));
        $audit->record($request->user(), 'product.image_uploaded', $product);

        return back()->with('status', 'Image saved.');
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
