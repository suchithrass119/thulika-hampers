<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Inventory\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'low_stock_threshold',
        'track_stock',
        'made_to_order',
        'is_default',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_paise' => 'integer',
            'compare_at_paise' => 'integer',
            'stock_on_hand' => 'integer',
            'low_stock_threshold' => 'integer',
            'track_stock' => 'boolean',
            'made_to_order' => 'boolean',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return HasMany<StockMovement, $this> */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function availability(): Availability
    {
        if ($this->made_to_order) {
            return Availability::MadeToOrder;
        }

        if (! $this->track_stock) {
            return Availability::InStock;
        }

        if ($this->stock_on_hand <= 0) {
            return Availability::SoldOut;
        }

        if ($this->stock_on_hand <= $this->low_stock_threshold) {
            return Availability::LowStock;
        }

        return Availability::InStock;
    }
}
