<?php

namespace App\Modules\Catalog\Services;

use App\Models\User;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Content\Services\AuditLogger;
use App\Modules\Inventory\Services\InventoryService;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ProductWriter
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(?Product $product, array $data, User $user): Product
    {
        return DB::transaction(function () use ($product, $data, $user): Product {
            $creating = $product === null;
            $product ??= new Product;

            $price = Money::rupeesToPaise((string) $data['price']);
            $compare = filled($data['compare_at'] ?? null) ? Money::rupeesToPaise((string) $data['compare_at']) : null;

            if ($price < 0 || ($compare !== null && $compare < 0)) {
                throw ValidationException::withMessages(['price' => 'Prices cannot be negative.']);
            }

            if ($compare !== null && $compare <= $price) {
                throw ValidationException::withMessages(['compare_at' => 'The regular price must be higher than the selling price.']);
            }

            $stock = (int) $data['stock'];
            if ($stock < 0) {
                throw ValidationException::withMessages(['stock' => 'Stock cannot be negative.']);
            }

            $product->name = (string) $data['name'];
            $product->slug = (string) $data['slug'];
            $product->summary = (string) ($data['summary'] ?? '');
            $product->description = (string) ($data['description'] ?? '');
            $product->is_featured = (bool) ($data['is_featured'] ?? false);
            $product->is_customizable = (bool) ($data['is_customizable'] ?? false);
            $product->sort_order = (int) ($data['sort_order'] ?? 0);
            $product->status = ProductStatus::from((string) $data['status']);
            $product->is_demo = (bool) ($data['is_demo'] ?? $product->is_demo ?? false);
            $product->save();

            $variant = $product->defaultVariant ?? new ProductVariant;
            $variant->product_id = $product->id;
            $variant->sku = (string) $data['sku'];
            $variant->name = 'Default';
            $variant->price_paise = $price;
            $variant->compare_at_paise = $compare;
            $variant->made_to_order = (bool) ($data['made_to_order'] ?? false);
            $variant->track_stock = ! $variant->made_to_order;
            $variant->is_default = true;
            $variant->is_active = true;
            $variant->save();

            $this->inventory->setStock($variant, $stock, $user, $creating ? 'opening' : 'adjustment');

            $product->categories()->sync($this->ids($data['categories'] ?? []));
            $product->occasions()->sync($this->ids($data['occasions'] ?? []));
            $product->collections()->sync($this->ids($data['collections'] ?? []));

            $this->audit->record($user, $creating ? 'product.created' : 'product.updated', $product, [
                'name' => $product->name,
                'slug' => $product->slug,
                'status' => $product->status->value,
                'sku' => $variant->sku,
                'price_paise' => $price,
            ]);

            return $product->fresh(['defaultVariant', 'images', 'categories', 'occasions', 'collections']) ?? $product;
        });
    }

    public function archive(Product $product, User $user): void
    {
        $product->status = ProductStatus::Archived;
        $product->save();
        $this->audit->record($user, 'product.archived', $product, ['name' => $product->name, 'slug' => $product->slug]);
    }

    public function restore(Product $product, User $user): void
    {
        $product->status = ProductStatus::Draft;
        $product->save();
        $this->audit->record($user, 'product.restored', $product, ['name' => $product->name, 'slug' => $product->slug, 'status' => ProductStatus::Draft->value]);
    }

    public function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'hamper';
        $slug = $base;
        $i = 2;

        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    /**
     * @return list<int>
     */
    private function ids(mixed $ids): array
    {
        if (! is_array($ids)) {
            return [];
        }

        return array_values(array_map('intval', $ids));
    }
}
