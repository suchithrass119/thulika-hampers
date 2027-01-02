<?php

namespace App\Modules\Catalog\Support;

use App\Modules\Content\Models\AuditLog;

final class CatalogueActivity
{
    /**
     * @return array{label: string, detail: string|null, icon: string}
     */
    public static function present(AuditLog $entry, ?string $subjectName = null): array
    {
        $label = match ($entry->action) {
            'product.created' => 'New product added',
            'product.updated' => 'Product updated',
            'product.archived' => 'Product archived',
            'product.restored' => 'Product restored',
            'category.created' => 'New category added',
            'category.updated' => 'Category updated',
            'category.archived' => 'Category archived',
            'category.restored' => 'Category restored',
            'occasion.created' => 'New occasion added',
            'occasion.updated' => 'Occasion updated',
            'occasion.archived' => 'Occasion archived',
            'occasion.restored' => 'Occasion restored',
            'collection.created' => 'New collection added',
            'collection.updated' => 'Collection updated',
            'collection.archived' => 'Collection archived',
            'collection.restored' => 'Collection restored',
            'inventory.adjusted' => 'Product stock adjusted',
            default => 'Catalogue record updated',
        };

        if (is_string($subjectName) && $subjectName !== '') {
            $label .= ': '.$subjectName;
        }

        $sku = $entry->properties['sku'] ?? null;
        $stock = $entry->properties['stock'] ?? $entry->properties['stock_on_hand'] ?? null;
        $detail = null;

        if ($entry->action === 'inventory.adjusted' && is_numeric($stock)) {
            $detail = ((int) $stock).' left';
        } elseif (is_string($sku) && $sku !== '') {
            $detail = $sku;
        }

        return [
            'label' => $label,
            'detail' => $detail,
            'icon' => match (true) {
                str_starts_with((string) $entry->action, 'product.') => 'package',
                str_starts_with((string) $entry->action, 'category.') => 'folder-tree',
                str_starts_with((string) $entry->action, 'occasion.') => 'calendar-heart',
                str_starts_with((string) $entry->action, 'collection.') => 'layers',
                $entry->action === 'inventory.adjusted' => 'boxes',
                default => 'clipboard-list',
            },
        ];
    }
}
