<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product instanceof Product
            ? $this->user()?->can('update', $product) === true
            : $this->user()?->can('create', Product::class) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $productId = $product instanceof Product ? $product->id : null;
        $variantId = $product instanceof Product ? $product->defaultVariant?->id : null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique(Product::class, 'slug')->ignore($productId)],
            'summary' => ['nullable', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sku' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9][A-Z0-9._-]*$/', Rule::unique(ProductVariant::class, 'sku')->ignore($variantId)],
            'price' => ['required', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'compare_at' => ['nullable', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'regular_price' => ['nullable', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'discounted_price' => ['nullable', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'is_featured' => ['sometimes', 'boolean'],
            'is_customizable' => ['sometimes', 'boolean'],
            'is_demo' => ['sometimes', 'boolean'],
            'made_to_order' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'categories' => ['nullable', 'array', 'max:20'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'occasions' => ['nullable', 'array', 'max:20'],
            'occasions.*' => ['integer', 'exists:occasions,id'],
            'collections' => ['nullable', 'array', 'max:20'],
            'collections.*' => ['integer', 'exists:collections,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'is_customizable' => $this->boolean('is_customizable'),
            'is_demo' => $this->boolean('is_demo'),
            'made_to_order' => $this->boolean('made_to_order'),
            'sku' => strtoupper((string) $this->input('sku')),
        ]);

        $regular = $this->input('regular_price');
        $discounted = $this->input('discounted_price');

        if (is_string($regular) && $regular !== '') {
            if (is_string($discounted) && $discounted !== '') {
                $this->merge([
                    'price' => $discounted,
                    'compare_at' => $regular,
                ]);
            } else {
                $this->merge([
                    'price' => $regular,
                    'compare_at' => $this->input('compare_at'),
                ]);
            }
        }
    }
}
