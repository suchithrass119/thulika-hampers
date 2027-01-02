<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Occasion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OccasionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $occasion = $this->route('occasion');

        return $occasion instanceof Occasion
            ? $this->user()?->can('update', $occasion) === true
            : $this->user()?->can('create', Occasion::class) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $occasion = $this->route('occasion');
        $occasionId = $occasion instanceof Occasion ? $occasion->id : null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique(Occasion::class, 'slug')->ignore($occasionId)],
            'tagline' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'status' => ['required', Rule::enum(RecordStatus::class)],
            'image' => ['nullable', 'file', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:180'],
            'products' => ['nullable', 'array', 'max:200'],
            'products.*' => ['integer', 'exists:products,id'],
        ];
    }
}
