<?php

namespace App\Modules\Catalog\Policies;

use App\Models\User;
use App\Modules\Catalog\Models\Occasion;

class OccasionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function view(User $user, Occasion $occasion): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Occasion $occasion): bool
    {
        return $this->viewAny($user);
    }

    public function archive(User $user, Occasion $occasion): bool
    {
        return $this->viewAny($user);
    }
}
