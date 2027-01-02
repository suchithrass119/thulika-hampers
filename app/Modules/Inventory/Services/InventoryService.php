<?php

namespace App\Modules\Inventory\Services;

use App\Models\User;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Inventory\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final class InventoryService
{
    public function setStock(ProductVariant $variant, int $quantity, ?User $user, string $reason = 'adjustment', ?string $note = null): ProductVariant
    {
        if ($quantity < 0) {
            throw new InvalidArgumentException('Stock cannot be negative.');
        }

        return DB::transaction(function () use ($variant, $quantity, $user, $reason, $note): ProductVariant {
            /** @var ProductVariant $locked */
            $locked = ProductVariant::query()->whereKey($variant->id)->lockForUpdate()->firstOrFail();
            $change = $quantity - $locked->stock_on_hand;
            $locked->stock_on_hand = $quantity;
            $locked->save();

            $movement = new StockMovement;
            $movement->product_variant_id = $locked->id;
            $movement->quantity_change = $change;
            $movement->balance_after = $quantity;
            $movement->reason = $reason;
            $movement->user_id = $user?->id;
            $movement->note = $note;
            $movement->save();

            return $locked->fresh() ?? $locked;
        });
    }
}
