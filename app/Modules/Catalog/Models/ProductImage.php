<?php

namespace App\Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * @property string $public_id
 * @property int|null $product_id
 * @property int|null $category_id
 * @property int|null $occasion_id
 * @property int|null $collection_id
 * @property int $sort_order
 * @property string $path
 * @property string $thumb_path
 * @property string $card_path
 */
class ProductImage extends Model
{
    protected $fillable = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ProductImage $image): void {
            if (blank($image->public_id)) {
                $image->public_id = (string) Str::ulid();
            }
        });
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<Occasion, $this> */
    public function occasion(): BelongsTo
    {
        return $this->belongsTo(Occasion::class);
    }

    /** @return BelongsTo<Collection, $this> */
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    public function url(string $size = 'card'): string
    {
        $allowed = ['thumb', 'card', 'full'];
        $size = in_array($size, $allowed, true) ? $size : 'card';

        return route('media.show', ['image' => $this->public_id, 'size' => $size]);
    }
}
