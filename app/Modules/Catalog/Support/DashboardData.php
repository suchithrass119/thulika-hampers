<?php

namespace App\Modules\Catalog\Support;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Content\Models\AuditLog;
use App\Support\Money;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Str;

final class DashboardData
{
    /** @var array{products: SupportCollection<int, Product>, variants: SupportCollection<int, ProductVariant>, images: SupportCollection<int, ProductImage>, parents: SupportCollection<int, Category>, totalCategories: int, totalOccasions: int, totalCollections: int}|null */
    private ?array $catalogueCache = null;

    /** @var array<string, mixed>|null */
    private ?array $gatherCache = null;

    /** @var array{count: int, items: SupportCollection<int, array<string, mixed>>}|null */
    private ?array $alertCache = null;

    /**
     * @return array<string, mixed>
     */
    public function gather(): array
    {
        return $this->gatherCache ??= $this->build();
    }

    /**
     * @return array<string, mixed>
     */
    private function build(): array
    {
        $snapshot = $this->catalogue();
        $products = $snapshot['products'];
        $variants = $snapshot['variants'];
        $categories = $snapshot['parents'];

        $totalCategories = $snapshot['totalCategories'];
        $totalOccasions = $snapshot['totalOccasions'];
        $totalCollections = $snapshot['totalCollections'];

        $featured = $products
            ->filter(fn (Product $product): bool => $product->is_featured && $product->status === ProductStatus::Active)
            ->take(3)
            ->values();

        $attention = $this->attentionItems($products, $variants);
        $images = $snapshot['images'];

        $featuredProducts = $featured->map(
            fn (Product $product): array => $this->productCard($product, $variants->get($product->id), $images->get($product->id)),
        );

        $lowStockItems = $attention['low']->map(
            fn (array $item): array => $this->withImage($item, $images->get($item['id'])),
        );
        $soldOutItems = $attention['sold']->map(
            fn (array $item): array => $this->withImage($item, $images->get($item['id'])),
        );

        $availability = $this->availabilityCounts($products, $variants);
        $activeProducts = $products->where('status', ProductStatus::Active)->count();
        $draftProducts = $products->where('status', ProductStatus::Draft)->count();
        $archivedProducts = $products->where('status', ProductStatus::Archived)->count();
        $featuredCount = $products->filter(
            fn (Product $product): bool => $product->is_featured && $product->status === ProductStatus::Active,
        )->count();

        $maxCategory = max(1, (int) $categories->max('products_count'));

        return [
            'totalProducts' => $products->count(),
            'activeProducts' => $activeProducts,
            'draftProducts' => $draftProducts,
            'archivedProducts' => $archivedProducts,
            'totalCategories' => $totalCategories,
            'totalOccasions' => $totalOccasions,
            'totalCollections' => $totalCollections,
            'inStockProducts' => $availability['healthy'] + $availability['low'],
            'outOfStockProducts' => $availability['sold'],
            'lowStockProducts' => $availability['low'],
            'madeToOrderProducts' => $availability['made'],
            'demoProducts' => $products->where('is_demo', true)->count(),
            'featuredCount' => $featuredCount,
            'featuredProducts' => $featuredProducts,
            'lowStockItems' => $lowStockItems,
            'soldOutItems' => $soldOutItems,
            'alertCount' => $availability['low'] + $availability['sold'],
            'recentActivity' => $this->activity(4),
            'categoryBars' => $categories->take(6)->map(fn (Category $category): array => [
                'label' => $category->name,
                'count' => (int) $category->products_count,
                'percent' => (int) round(((int) $category->products_count / $maxCategory) * 100),
                'href' => route('admin.categories.show', $category),
            ])->values(),
            'statusChart' => $this->donut([
                ['label' => 'Active', 'count' => $activeProducts, 'tone' => 'burgundy'],
                ['label' => 'Draft', 'count' => $draftProducts, 'tone' => 'champagne'],
                ['label' => 'Archived', 'count' => $archivedProducts, 'tone' => 'muted'],
            ]),
            'stockChart' => $this->donut([
                ['label' => 'In stock', 'count' => $availability['healthy'], 'tone' => 'success'],
                ['label' => 'Low stock', 'count' => $availability['low'], 'tone' => 'warning'],
                ['label' => 'Sold out', 'count' => $availability['sold'], 'tone' => 'danger'],
                ['label' => 'Made to order', 'count' => $availability['made'], 'tone' => 'burgundy'],
            ]),
        ];
    }

    /**
     * @return array{count: int, items: SupportCollection<int, array<string, mixed>>}
     */
    public function alerts(): array
    {
        return $this->alertCache ??= $this->buildAlerts();
    }

    /**
     * @return array{count: int, items: SupportCollection<int, array<string, mixed>>}
     */
    private function buildAlerts(): array
    {
        $snapshot = $this->catalogue();
        $products = $snapshot['products']->sortBy('name')->values();
        $variants = $snapshot['variants'];

        $attention = $this->attentionItems($products, $variants, 5);
        $images = $snapshot['images'];

        $items = $attention['low']->concat($attention['sold'])->take(5)->map(
            fn (array $item): array => $this->withImage($item, $images->get($item['id'])),
        )->values();

        $counts = $this->availabilityCounts($products, $variants);

        return [
            'count' => $counts['low'] + $counts['sold'],
            'items' => $items,
        ];
    }

    /**
     * @return array{products: SupportCollection<int, Product>, variants: SupportCollection<int, ProductVariant>, images: SupportCollection<int, ProductImage>, parents: SupportCollection<int, Category>, totalCategories: int, totalOccasions: int, totalCollections: int}
     */
    private function catalogue(): array
    {
        if ($this->catalogueCache !== null) {
            return $this->catalogueCache;
        }

        $products = Product::query()
            ->orderByDesc('id')
            ->get(['id', 'name', 'status', 'is_featured', 'is_demo', 'created_at']);

        $variants = ProductVariant::query()
            ->where('is_default', true)
            ->get()
            ->keyBy('product_id');

        $categories = Category::query()
            ->where('status', '!=', CategoryStatus::Archived)
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return $this->catalogueCache = [
            'products' => $products,
            'variants' => $variants,
            'images' => $this->primaryImages($products->pluck('id')),
            'parents' => $categories->whereNull('parent_id')->values(),
            'totalCategories' => $categories->count(),
            'totalOccasions' => Occasion::query()->where('status', '!=', RecordStatus::Archived)->count(),
            'totalCollections' => Collection::query()->where('status', '!=', RecordStatus::Archived)->count(),
        ];
    }

    /**
     * @param  SupportCollection<int, int|string>  $productIds
     * @return SupportCollection<int, ProductImage>
     */
    private function primaryImages(SupportCollection $productIds): SupportCollection
    {
        if ($productIds->isEmpty()) {
            return collect();
        }

        return ProductImage::query()
            ->whereIn('product_id', $productIds->all())
            ->orderBy('sort_order')
            ->get()
            ->unique('product_id')
            ->keyBy('product_id');
    }

    /**
     * @param  SupportCollection<int, Product>  $products
     * @param  SupportCollection<int, ProductVariant>  $variants
     * @return array{healthy: int, low: int, sold: int, made: int}
     */
    private function availabilityCounts(SupportCollection $products, SupportCollection $variants): array
    {
        $counts = ['healthy' => 0, 'low' => 0, 'sold' => 0, 'made' => 0];

        foreach ($products as $product) {
            $variant = $variants->get($product->id);
            if (! $variant instanceof ProductVariant) {
                continue;
            }

            match ($variant->availability()) {
                Availability::MadeToOrder => $counts['made']++,
                Availability::SoldOut => $counts['sold']++,
                Availability::LowStock => $counts['low']++,
                Availability::InStock => $counts['healthy']++,
            };
        }

        return $counts;
    }

    /**
     * @param  SupportCollection<int, Product>  $products
     * @param  SupportCollection<int, ProductVariant>  $variants
     * @return array{low: SupportCollection<int, array<string, mixed>>, sold: SupportCollection<int, array<string, mixed>>}
     */
    private function attentionItems(SupportCollection $products, SupportCollection $variants, int $limit = 4): array
    {
        $low = collect();
        $sold = collect();

        foreach ($products->sortBy('name') as $product) {
            $variant = $variants->get($product->id);
            if (! $variant instanceof ProductVariant) {
                continue;
            }

            $card = $this->productCard($product, $variant, null);

            if ($variant->availability() === Availability::LowStock && $low->count() < $limit) {
                $low->push($card);
            }

            if ($variant->availability() === Availability::SoldOut && $sold->count() < $limit) {
                $sold->push($card);
            }
        }

        return ['low' => $low->values(), 'sold' => $sold->values()];
    }

    /**
     * @return array<string, mixed>
     */
    private function productCard(Product $product, mixed $variant, mixed $image): array
    {
        $availability = $variant instanceof ProductVariant ? $variant->availability() : null;
        $stock = $variant instanceof ProductVariant ? $variant->stock_on_hand : 0;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $variant instanceof ProductVariant ? $variant->sku : '—',
            'price' => $variant instanceof ProductVariant ? Money::format($variant->price_paise) : '—',
            'stock' => $stock,
            'featured' => (bool) $product->is_featured,
            'demo' => (bool) $product->is_demo,
            'status' => $product->status->value,
            'madeToOrder' => $variant instanceof ProductVariant && $variant->made_to_order,
            'availability' => $availability?->label() ?? 'Unavailable',
            'availabilityKey' => $availability === null ? 'sold_out' : $availability->value,
            'image' => $image instanceof ProductImage ? $image->url('thumb') : null,
            'showUrl' => route('admin.products.show', $product),
            'editUrl' => route('admin.products.edit', $product),
            'inventoryUrl' => $variant instanceof ProductVariant ? route('admin.inventory.show', $variant) : route('admin.inventory.index'),
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function withImage(array $item, mixed $image): array
    {
        $item['image'] = $image instanceof ProductImage ? $image->url('thumb') : null;

        return $item;
    }

    /**
     * @return SupportCollection<int, array{label: string, detail: string|null, icon: string, when: string, stamp: string, datetime: string}>
     */
    private function activity(int $limit): SupportCollection
    {
        $entries = AuditLog::query()
            ->whereIn('action', [
                'product.created', 'product.updated', 'product.archived', 'product.restored',
                'category.created', 'category.updated', 'category.archived', 'category.restored',
                'occasion.created', 'occasion.updated', 'occasion.archived', 'occasion.restored',
                'collection.created', 'collection.updated', 'collection.archived', 'collection.restored',
                'inventory.adjusted',
            ])
            ->latest('id')
            ->limit($limit)
            ->get();

        $names = $this->subjectNames($entries);

        return $entries->map(function (AuditLog $entry) use ($names): array {
            $key = $entry->subject_type.'#'.$entry->subject_id;
            $presented = CatalogueActivity::present($entry, $names[$key] ?? $this->fallbackSubjectName($entry));

            return [
                'label' => $presented['label'],
                'detail' => $presented['detail'],
                'icon' => $presented['icon'],
                'when' => $entry->created_at?->timezone(config('app.timezone'))->diffForHumans() ?? '',
                'stamp' => $entry->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') ?? '',
                'datetime' => $entry->created_at?->toIso8601String() ?? '',
            ];
        });
    }

    /**
     * @param  SupportCollection<int, AuditLog>  $entries
     * @return array<string, string>
     */
    private function subjectNames(SupportCollection $entries): array
    {
        $grouped = $entries->groupBy('subject_type');
        $names = [];

        $map = [
            Product::class => Product::class,
            Category::class => Category::class,
            Occasion::class => Occasion::class,
            Collection::class => Collection::class,
            ProductVariant::class => ProductVariant::class,
        ];

        foreach ($map as $type => $model) {
            $ids = $grouped->get($type, collect())->pluck('subject_id')->filter()->unique()->all();
            if ($ids === []) {
                continue;
            }

            if ($model === ProductVariant::class) {
                $variants = ProductVariant::query()->with('product:id,name')->whereIn('id', $ids)->get();
                foreach ($variants as $variant) {
                    $product = $variant->product;
                    $names[$type.'#'.$variant->id] = $product instanceof Product ? $product->name : $variant->sku;
                }

                continue;
            }

            foreach ($model::query()->whereIn('id', $ids)->get(['id', 'name']) as $record) {
                $names[$type.'#'.$record->id] = (string) $record->name;
            }
        }

        return $names;
    }

    private function fallbackSubjectName(AuditLog $entry): ?string
    {
        $name = $entry->properties['name'] ?? null;
        if (is_string($name) && $name !== '') {
            return $name;
        }

        $slug = $entry->properties['slug'] ?? null;
        if (! is_string($slug) || $slug === '') {
            return null;
        }

        return Str::headline($slug);
    }

    /**
     * @param  list<array{label: string, count: int, tone: string}>  $slices
     * @return array{total: int, slices: list<array{label: string, count: int, tone: string, percent: int, dash: float, gap: float, offset: float}>}
     */
    private function donut(array $slices): array
    {
        $total = array_sum(array_column($slices, 'count'));
        $safeTotal = max(1, $total);
        $circumference = 2 * M_PI * 36;
        $offset = 0.0;
        $prepared = [];

        foreach ($slices as $slice) {
            $length = ($slice['count'] / $safeTotal) * $circumference;
            $prepared[] = [
                'label' => $slice['label'],
                'count' => $slice['count'],
                'tone' => $slice['tone'],
                'percent' => (int) round(($slice['count'] / $safeTotal) * 100),
                'dash' => round($length, 2),
                'gap' => round($circumference - $length, 2),
                'offset' => round(-$offset, 2),
            ];
            $offset += $length;
        }

        return [
            'total' => $total,
            'slices' => $prepared,
        ];
    }
}
