<?php

namespace App\Modules\Inventory\Policies;

use App\Models\User;
use App\Modules\Catalog\Models\ProductVariant;

class InventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function view(User $user, ProductVariant $variant): bool
    {
        return $this->viewAny($user);
    }

    public function adjust(User $user, ProductVariant $variant): bool
    {
        return $this->viewAny($user);
    }
}
