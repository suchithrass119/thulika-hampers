<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Catalog\Enums\CollectionType;
use App\Modules\Catalog\Enums\RecordStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property CollectionType $type
 * @property RecordStatus $status
 * @property bool $is_active
 * @property bool $is_demo
 * @property int $sort_order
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
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CollectionType::class,
            'status' => RecordStatus::class,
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

    /** @return HasMany<ProductImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /** @return HasOne<ProductImage, $this> */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderBy('sort_order');
    }

    /** @param  Builder<Collection>  $query */
    public function scopePubliclyVisible(Builder $query): void
    {
        $query->where('status', RecordStatus::Active)->where('is_active', true);
    }

    public function isPublic(): bool
    {
        return $this->status === RecordStatus::Active && $this->is_active;
    }
}
