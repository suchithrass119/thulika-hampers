<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\CollectionType;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $collection = $this->route('collection');

        return $collection instanceof Collection
            ? $this->user()?->can('update', $collection) === true
            : $this->user()?->can('create', Collection::class) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $collection = $this->route('collection');
        $collectionId = $collection instanceof Collection ? $collection->id : null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique(Collection::class, 'slug')->ignore($collectionId)],
            'tagline' => ['nullable', 'string', 'max:180'],
            'type' => ['required', Rule::enum(CollectionType::class)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'status' => ['required', Rule::enum(RecordStatus::class)],
            'is_demo' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'file', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:180'],
            'products' => ['nullable', 'array', 'max:200'],
            'products.*' => ['integer', 'exists:products,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_demo' => $this->boolean('is_demo'),
        ]);
    }
}
