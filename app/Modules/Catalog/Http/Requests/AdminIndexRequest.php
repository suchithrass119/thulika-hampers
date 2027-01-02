<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrator() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', 'string', Rule::in(['', 'all', ...array_column(ProductStatus::cases(), 'value'), ...array_column(RecordStatus::cases(), 'value')])],
            'category' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'occasion' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'collection' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'parent' => ['nullable', 'string', 'max:80', 'regex:/^(all|root|[a-z0-9]+(?:-[a-z0-9]+)*)$/'],
            'type' => ['nullable', 'string', Rule::in(['', 'all', 'curated', 'seasonal', 'editorial'])],
            'availability' => ['nullable', 'string', Rule::in(['', 'all', ...array_column(Availability::cases(), 'value')])],
            'sort' => ['nullable', 'string', Rule::in(['name', 'newest', 'oldest', 'price_asc', 'price_desc', 'stock_asc', 'stock_desc', 'order', 'status'])],
            'per_page' => ['nullable', 'integer', Rule::in([10, 20, 50])],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function search(): string
    {
        return trim((string) ($this->validated('q') ?? ''));
    }

    public function filter(string $key, string $default = ''): string
    {
        $value = (string) ($this->validated($key) ?? $default);

        return in_array($value, ['all', ''], true) ? '' : $value;
    }

    public function sort(string $default = 'order'): string
    {
        return (string) ($this->validated('sort') ?? $default);
    }

    public function perPage(): int
    {
        $perPage = (int) ($this->validated('per_page') ?? 10);

        return in_array($perPage, [10, 20, 50], true) ? $perPage : 10;
    }

    /**
     * @return array<string, string>
     */
    public function queryValues(): array
    {
        return array_filter([
            'q' => $this->search(),
            'status' => $this->filter('status'),
            'category' => $this->filter('category'),
            'occasion' => $this->filter('occasion'),
            'collection' => $this->filter('collection'),
            'parent' => $this->filter('parent'),
            'type' => $this->filter('type'),
            'availability' => $this->filter('availability'),
            'sort' => $this->sort(),
            'per_page' => (string) $this->perPage(),
        ], fn (string $value): bool => $value !== '');
    }
}
