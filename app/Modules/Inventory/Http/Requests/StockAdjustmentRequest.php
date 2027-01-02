<?php

namespace App\Modules\Inventory\Http\Requests;

use App\Modules\Catalog\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $variant = $this->route('variant');

        return $variant instanceof ProductVariant && $this->user()?->can('adjust', $variant) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'reason' => ['required', 'string', Rule::in(['adjustment', 'recount', 'damage', 'correction'])],
            'note' => ['nullable', 'string', 'max:180'],
        ];
    }
}
