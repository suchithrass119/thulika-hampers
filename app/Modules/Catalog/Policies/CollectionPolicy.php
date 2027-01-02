<?php

namespace App\Modules\Catalog\Policies;

use App\Models\User;
use App\Modules\Catalog\Models\Collection;

class CollectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function view(User $user, Collection $collection): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Collection $collection): bool
    {
        return $this->viewAny($user);
    }

    public function archive(User $user, Collection $collection): bool
    {
        return $this->viewAny($user);
    }
}
