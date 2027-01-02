<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Catalog\Enums\CollectionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property CollectionType $type
 */
class Collection extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'tagline',
        'image_key',
        'image_alt',
        'sort_order',
        'is_active',
        'is_demo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CollectionType::class,
            'is_active' => 'boolean',
            'is_demo' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsToMany<Product, $this> */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }
}
