<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use Database\Seeders\CatalogueDemoSeeder;
use Tests\TestCase;

class AdminCatalogueTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_admin_pages_use_the_shared_layout_and_real_catalogue_counts(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard K — Royal Luxury Business Suite')
            ->assertSee('Total products')
            ->assertSee('Active products')
            ->assertSee('Categories')
            ->assertSee('Collections')
            ->assertSee('Occasions')
            ->assertSee('Add occasion')
            ->assertDontSee('Revenue')
            ->assertDontSee('Best-selling')
            ->assertDontSee('₹38,560')
            ->assertSee('© '.now()->year.' Thulika Hampers. All rights reserved.');

        $this->actingAs($admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Product management')
            ->assertSee('The Midnight Keepsake')
            ->assertSee('Reset filters');

        $this->actingAs($admin)->get(route('admin.occasions.index'))->assertOk()->assertSee('Occasion management');
        $this->actingAs($admin)->get(route('admin.collections.index'))->assertOk()->assertSee('Collection management');
        $this->actingAs($admin)->get(route('admin.inventory.index'))->assertOk()->assertSee('Inventory management');
    }

    public function test_admin_filters_reject_unlisted_sort_and_page_sizes(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->get('/admin/products?sort=drop table')->assertSessionHasErrors('sort');
        $this->actingAs($admin)->get('/admin/products?per_page=999')->assertSessionHasErrors('per_page');
        $this->actingAs($admin)->get('/admin/products?q='.rawurlencode('<script>alert(1)</script>'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_occasion_and_collection_can_be_managed_and_hidden_when_inactive(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->post(route('admin.occasions.store'), [
            'name' => 'Housewarming',
            'slug' => 'housewarming',
            'tagline' => 'For a new home',
            'status' => 'active',
            'sort_order' => 9,
        ])->assertRedirect();

        $occasion = Occasion::query()->where('slug', 'housewarming')->firstOrFail();
        $this->assertTrue($occasion->isPublic());
        $this->get(route('home'))->assertSee('Housewarming');

        $this->actingAs($admin)->put(route('admin.occasions.update', $occasion), [
            'name' => 'Housewarming',
            'slug' => 'housewarming',
            'status' => 'disabled',
            'sort_order' => 9,
        ])->assertRedirect();

        $this->get(route('home'))->assertDontSee('Housewarming');

        $this->actingAs($admin)->post(route('admin.collections.store'), [
            'name' => 'Luxury gifts',
            'slug' => 'luxury-gifts',
            'type' => 'curated',
            'status' => 'active',
            'sort_order' => 8,
        ])->assertRedirect();

        $collection = Collection::query()->where('slug', 'luxury-gifts')->firstOrFail();
        $this->assertSame(RecordStatus::Active, $collection->status);
        $this->get(route('shop.index', ['collection' => 'luxury-gifts']))->assertOk();
    }

    public function test_occasion_and_collection_lifecycle_includes_assignment_and_archive(): void
    {
        $admin = User::factory()->administrator()->create();
        $product = Product::query()->where('slug', 'midnight-keepsake')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.occasions.store'), [
            'name' => 'Approval occasion',
            'slug' => 'approval-occasion',
            'tagline' => 'Created for lifecycle testing',
            'status' => 'active',
            'sort_order' => 20,
            'products' => [$product->id],
        ])->assertRedirect();

        $occasion = Occasion::query()->where('slug', 'approval-occasion')->firstOrFail();
        $this->assertTrue($occasion->products()->whereKey($product->id)->exists());
        $this->get(route('home'))->assertSee('Approval occasion');
        $this->get(route('shop.index', ['occasion' => 'approval-occasion']))
            ->assertOk()
            ->assertSee('The Midnight Keepsake');

        $this->actingAs($admin)->put(route('admin.occasions.update', $occasion), [
            'name' => 'Approval occasion edited',
            'slug' => 'approval-occasion',
            'tagline' => 'Edited for lifecycle testing',
            'status' => 'active',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $this->assertSame('Approval occasion edited', $occasion->fresh()?->name);

        $this->actingAs($admin)->put(route('admin.occasions.update', $occasion), [
            'name' => 'Approval occasion edited',
            'slug' => 'approval-occasion',
            'status' => 'disabled',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $this->get(route('home'))->assertDontSee('Approval occasion edited');
        $this->get(route('shop.index'))->assertDontSee('Approval occasion edited');

        $this->actingAs($admin)->put(route('admin.occasions.update', $occasion), [
            'name' => 'Approval occasion edited',
            'slug' => 'approval-occasion',
            'status' => 'active',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $this->get(route('home'))->assertSee('Approval occasion edited');

        $this->actingAs($admin)->post(route('admin.occasions.archive', $occasion))->assertRedirect();
        $occasion->refresh();
        $this->assertSame(RecordStatus::Archived, $occasion->status);
        $this->get(route('home'))->assertDontSee('Approval occasion edited');

        $this->actingAs($admin)->post(route('admin.collections.store'), [
            'name' => 'Approval collection',
            'slug' => 'approval-collection',
            'tagline' => 'Created for lifecycle testing',
            'type' => 'curated',
            'status' => 'active',
            'sort_order' => 20,
            'products' => [$product->id],
        ])->assertRedirect();

        $collection = Collection::query()->where('slug', 'approval-collection')->firstOrFail();
        $this->assertTrue($collection->products()->whereKey($product->id)->exists());
        $this->assertTrue($collection->isPublic());
        $this->get(route('shop.index', ['collection' => 'approval-collection']))
            ->assertOk()
            ->assertSee('The Midnight Keepsake')
            ->assertDontSee('Rose Reverie');

        $this->actingAs($admin)->put(route('admin.collections.update', $collection), [
            'name' => 'Approval collection edited',
            'slug' => 'approval-collection',
            'tagline' => 'Edited for lifecycle testing',
            'type' => 'curated',
            'status' => 'active',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $collection->refresh();
        $this->assertSame('Approval collection edited', $collection->name);

        $this->actingAs($admin)->put(route('admin.collections.update', $collection), [
            'name' => 'Approval collection edited',
            'slug' => 'approval-collection',
            'type' => 'curated',
            'status' => 'disabled',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $collection->refresh();
        $this->assertFalse($collection->isPublic());
        $this->get(route('shop.index', ['collection' => 'approval-collection']))
            ->assertOk()
            ->assertDontSee('The Midnight Keepsake');

        $this->actingAs($admin)->put(route('admin.collections.update', $collection), [
            'name' => 'Approval collection edited',
            'slug' => 'approval-collection',
            'type' => 'curated',
            'status' => 'active',
            'sort_order' => 21,
            'products' => [$product->id],
        ])->assertRedirect();
        $collection->refresh();
        $this->assertTrue($collection->isPublic());
        $this->get(route('shop.index', ['collection' => 'approval-collection']))
            ->assertOk()
            ->assertSee('The Midnight Keepsake');

        $this->actingAs($admin)->post(route('admin.collections.archive', $collection))->assertRedirect();
        $collection->refresh();
        $this->assertSame(RecordStatus::Archived, $collection->status);
        $this->get(route('shop.index', ['collection' => 'approval-collection']))
            ->assertOk()
            ->assertDontSee('The Midnight Keepsake');
    }

    public function test_archived_product_can_be_restored_as_a_draft(): void
    {
        $admin = User::factory()->administrator()->create();
        $product = Product::query()->where('slug', 'blush-parcel')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.archive', $product))->assertRedirect();
        $this->get(route('shop.show', $product->slug))->assertNotFound();

        $this->actingAs($admin)->post(route('admin.products.restore', $product))->assertRedirect();
        $this->assertSame(ProductStatus::Draft, $product->fresh()?->status);
        $this->get(route('shop.show', $product->slug))->assertNotFound();
    }

    public function test_stock_adjustment_rejects_negative_values_and_records_history(): void
    {
        $admin = User::factory()->administrator()->create();
        $variant = ProductVariant::query()->where('sku', 'TH-MID-001')->firstOrFail();

        $this->actingAs($admin)->from(route('admin.inventory.show', $variant))
            ->post(route('admin.inventory.adjust', $variant), [
                'stock' => -1,
                'reason' => 'adjustment',
            ])->assertRedirect(route('admin.inventory.show', $variant))->assertSessionHasErrors('stock');

        $this->actingAs($admin)->post(route('admin.inventory.adjust', $variant), [
            'stock' => 11,
            'reason' => 'recount',
            'note' => 'Shelf recount',
        ])->assertRedirect(route('admin.inventory.show', $variant));

        $this->assertSame(11, $variant->fresh()?->stock_on_hand);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'balance_after' => 11,
            'reason' => 'recount',
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'inventory.adjusted']);
    }

    public function test_customer_cannot_open_catalogue_admin_modules(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.occasions.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.collections.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.inventory.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.occasions.store'), [
            'name' => 'Hacked',
            'slug' => 'hacked',
            'status' => 'active',
        ])->assertForbidden();
    }
}
