<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Http\Requests\CatalogueIndexRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Services\CataloguePresenter;
use App\Modules\Catalog\Services\CatalogueQuery;
use App\Modules\DesignSystem\Logo;
use Illuminate\Contracts\View\View;

final class ShopController
{
    public function index(CatalogueIndexRequest $request, CatalogueQuery $query, CataloguePresenter $presenter): View
    {
        $filters = $request->filters();
        $products = $query->paginate($filters);
        $cards = $products->getCollection()->map(fn (Product $product) => $presenter->productCard($product));

        return view('storefront.shop', [
            'logo' => Logo::Brush,
            'filters' => $filters,
            'products' => $cards,
            'paginator' => $products,
            'categories' => Category::query()->where('status', CategoryStatus::Active)->orderBy('sort_order')->orderBy('name')->get(),
            'occasions' => Occasion::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'collections' => Collection::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'availabilities' => Availability::cases(),
            'sampleData' => Product::query()->published()->where('is_demo', true)->exists(),
        ]);
    }

    public function show(string $slug, CataloguePresenter $presenter): View
    {
        $product = Product::query()
            ->published()
            ->where('slug', $slug)
            ->with(['defaultVariant', 'images', 'primaryImage', 'categories', 'occasions'])
            ->firstOrFail();

        return view('storefront.product', [
            'logo' => Logo::Brush,
            'product' => $product,
            'card' => $presenter->productCard($product),
            'sampleData' => $product->is_demo,
        ]);
    }
}
