<?php

namespace App\Modules\Catalog\Enums;

enum Availability: string
{
    case InStock = 'in_stock';
    case LowStock = 'low_stock';
    case MadeToOrder = 'made_to_order';
    case SoldOut = 'sold_out';

    public function label(): string
    {
        return match ($this) {
            self::InStock => 'Ready to send',
            self::LowStock => 'Only a few left',
            self::MadeToOrder => 'Made to order',
            self::SoldOut => 'Sold out',
        };
    }

    public function canBeOrdered(): bool
    {
        return $this !== self::SoldOut;
    }
}
