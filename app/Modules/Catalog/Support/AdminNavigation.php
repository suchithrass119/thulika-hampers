<?php

namespace App\Modules\Catalog\Support;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;

final class AdminNavigation
{
    /**
     * @return list<array{label: string, items: list<array{label: string, route?: string, icon: string, match: list<string>, enabled: bool, upcoming: bool}>}>
     */
    public function groups(?User $user): array
    {
        $catalogue = $user !== null && $user->can('viewAny', Product::class);
        $categories = $user !== null && $user->can('viewAny', Category::class);
        $occasions = $user !== null && $user->can('viewAny', Occasion::class);
        $collections = $user !== null && $user->can('viewAny', Collection::class);
        $inventory = $catalogue;

        return [
            [
                'label' => 'Overview',
                'items' => [
                    $this->item('Dashboard', 'admin.dashboard', 'house', ['admin.dashboard'], $catalogue),
                ],
            ],
            [
                'label' => 'Products',
                'items' => [
                    $this->item('Products', 'admin.products.index', 'package', ['admin.products.*'], $catalogue),
                    $this->item('Categories', 'admin.categories.index', 'folder-tree', ['admin.categories.*'], $categories),
                    $this->item('Occasions', 'admin.occasions.index', 'calendar-heart', ['admin.occasions.*'], $occasions),
                    $this->item('Collections', 'admin.collections.index', 'layers', ['admin.collections.*'], $collections),
                    $this->item('Inventory', 'admin.inventory.index', 'boxes', ['admin.inventory.*'], $inventory),
                ],
            ],
            [
                'label' => 'Commerce',
                'items' => [
                    $this->upcoming('Orders', 'shopping-cart'),
                    $this->upcoming('Customers', 'users'),
                    $this->upcoming('Payments', 'credit-card'),
                    $this->upcoming('Reports', 'chart-column'),
                ],
            ],
            [
                'label' => 'Settings',
                'items' => [
                    $this->item('Account settings', 'admin.account.settings', 'settings', ['admin.account.settings'], $user !== null),
                    $this->item('Account security', 'admin.account.security', 'lock', ['admin.account.security', 'admin.two-factor'], $user !== null),
                ],
            ],
        ];
    }

    /**
     * @param  list<string>  $match
     * @return array{label: string, route?: string, icon: string, match: list<string>, enabled: bool, upcoming: bool}
     */
    private function item(string $label, string $route, string $icon, array $match, bool $enabled): array
    {
        return [
            'label' => $label,
            'route' => $route,
            'icon' => $icon,
            'match' => $match,
            'enabled' => $enabled,
            'upcoming' => false,
        ];
    }

    /**
     * @return array{label: string, icon: string, match: list<string>, enabled: bool, upcoming: bool}
     */
    private function upcoming(string $label, string $icon): array
    {
        return [
            'label' => $label,
            'icon' => $icon,
            'match' => [],
            'enabled' => false,
            'upcoming' => true,
        ];
    }
}
