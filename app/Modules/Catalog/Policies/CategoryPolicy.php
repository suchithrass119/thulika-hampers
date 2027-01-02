<?php

namespace App\Modules\Catalog\Policies;

use App\Models\User;
use App\Modules\Catalog\Models\Category;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->isAdministrator();
    }

    public function view(User $user, Category $category): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Category $category): bool
    {
        return $this->viewAny($user);
    }

    public function archive(User $user, Category $category): bool
    {
        return $this->viewAny($user);
    }

    public function restore(User $user, Category $category): bool
    {
        return $this->viewAny($user);
    }
}
