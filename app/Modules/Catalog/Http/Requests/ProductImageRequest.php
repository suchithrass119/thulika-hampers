<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product instanceof Product && $this->user()?->can('update', $product) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'image' => ['required_without:images', 'nullable', 'file', 'max:2048'],
            'images' => ['required_without:image', 'nullable', 'array', 'max:8'],
            'images.*' => ['file', 'max:2048'],
            'alt_text' => ['required', 'string', 'max:180'],
        ];
    }
}
