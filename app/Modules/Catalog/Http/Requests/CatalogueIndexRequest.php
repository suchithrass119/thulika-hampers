<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\Availability;
use App\Support\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class CatalogueIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'occasion' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'collection' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'availability' => ['nullable', 'string', Rule::in(array_column(Availability::cases(), 'value'))],
            'min' => ['nullable', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'max' => ['nullable', 'string', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'sort' => ['nullable', 'string', Rule::in(['newest', 'price_asc', 'price_desc', 'name'])],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ];
    }

    /**
     * @return array{q?: string, category?: string, occasion?: string, collection?: string, availability?: string, min?: int|null, max?: int|null, sort?: string}
     */
    public function filters(): array
    {
        $data = $this->validated();

        return [
            'q' => (string) ($data['q'] ?? ''),
            'category' => (string) ($data['category'] ?? ''),
            'occasion' => (string) ($data['occasion'] ?? ''),
            'collection' => (string) ($data['collection'] ?? ''),
            'availability' => (string) ($data['availability'] ?? ''),
            'min' => $this->paise($data['min'] ?? null),
            'max' => $this->paise($data['max'] ?? null),
            'sort' => (string) ($data['sort'] ?? 'newest'),
        ];
    }

    private function paise(mixed $value): ?int
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        try {
            return Money::rupeesToPaise($value);
        } catch (InvalidArgumentException) {
            return null;
        }
    }
}
