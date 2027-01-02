<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Models\Category;
use Illuminate\Validation\ValidationException;

final class CategoryGuard
{
    public function assertParentIsSafe(?int $parentId, ?int $categoryId): void
    {
        if ($parentId === null) {
            return;
        }

        if ($categoryId !== null && $parentId === $categoryId) {
            throw ValidationException::withMessages(['parent_id' => 'A category cannot be its own parent.']);
        }

        $seen = [];
        $current = Category::query()->find($parentId);

        while ($current !== null) {
            if (in_array($current->id, $seen, true)) {
                throw ValidationException::withMessages(['parent_id' => 'This parent would create a circular category.']);
            }

            $seen[] = $current->id;

            if ($categoryId !== null && $current->id === $categoryId) {
                throw ValidationException::withMessages(['parent_id' => 'A category cannot sit under one of its own children.']);
            }

            $current = $current->parent_id === null ? null : Category::query()->find($current->parent_id);
        }
    }

    public function assertCanArchive(Category $category): void
    {
        if (! $category->exists) {
            return;
        }

        if ($category->products()->exists() || $category->children()->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Move or archive the products and subcategories before archiving this category.',
            ]);
        }
    }
}
