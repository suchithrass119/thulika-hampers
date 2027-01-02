<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Http\Requests\AdminSearchRequest;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

final class SearchController extends Controller
{
    public function __invoke(AdminSearchRequest $request): View
    {
        $this->authorize('viewAny', Product::class);

        $search = $request->search();
        $like = $search === '' ? '' : '%'.addcslashes($search, '%_\\').'%';

        $products = collect();
        $categories = collect();
        $occasions = collect();
        $collections = collect();

        if ($like !== '') {
            $products = Product::query()
                ->with(['defaultVariant', 'primaryImage'])
                ->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhereHas('defaultVariant', fn (Builder $variants) => $variants->where('sku', 'like', $like));
                })
                ->orderBy('name')
                ->limit(8)
                ->get();

            $categories = Category::query()
                ->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)->orWhere('slug', 'like', $like);
                })
                ->orderBy('name')
                ->limit(6)
                ->get();

            $occasions = Occasion::query()
                ->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)->orWhere('slug', 'like', $like);
                })
                ->orderBy('name')
                ->limit(6)
                ->get();

            $collections = Collection::query()
                ->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)->orWhere('slug', 'like', $like);
                })
                ->orderBy('name')
                ->limit(6)
                ->get();
        }

        return view('admin.search', [
            'search' => $search,
            'products' => $products,
            'categories' => $categories,
            'occasions' => $occasions,
            'collections' => $collections,
        ]);
    }
}
