<?php

namespace Tests\Feature\Security;

use App\Models\User;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Customers\Enums\UserRole;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminCatalogueSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_stored_occasion_names_are_escaped(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->post(route('admin.occasions.store'), [
            'name' => '<script>alert(1)</script>',
            'slug' => 'xss-occasion',
            'status' => 'active',
        ])->assertRedirect();

        $this->actingAs($admin)->get(route('admin.occasions.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_inactive_occasion_images_are_not_public(): void
    {
        $admin = User::factory()->administrator()->create();
        $this->actingAs($admin)->post(route('admin.occasions.store'), [
            'name' => 'Hidden occasion',
            'slug' => 'hidden-occasion',
            'status' => 'disabled',
            'image' => new UploadedFile(resource_path('images/storefront/product-midnight.jpg'), 'photo.jpg', 'image/jpeg', null, true),
            'image_alt' => 'Hidden occasion photograph',
        ])->assertRedirect();

        $occasion = Occasion::query()->where('slug', 'hidden-occasion')->firstOrFail();
        $image = $occasion->images()->first();
        $this->assertNotNull($image);

        $this->post(route('logout'));
        $this->get($image->url('card'))->assertNotFound();
    }

    public function test_stock_reason_must_be_allowlisted(): void
    {
        $admin = User::factory()->administrator()->create();
        $variant = ProductVariant::query()->where('sku', 'TH-MID-001')->firstOrFail();

        $this->actingAs($admin)->from(route('admin.inventory.show', $variant))
            ->post(route('admin.inventory.adjust', $variant), [
                'stock' => 3,
                'reason' => 'drop table',
            ])->assertSessionHasErrors('reason');
    }

    public function test_guest_cannot_adjust_stock(): void
    {
        $variant = ProductVariant::query()->where('sku', 'TH-MID-001')->firstOrFail();

        $this->post(route('admin.inventory.adjust', $variant), [
            'stock' => 1,
            'reason' => 'adjustment',
        ])->assertRedirect('/login');

        $this->assertSame(8, $variant->fresh()?->stock_on_hand);
    }

    public function test_role_cannot_be_changed_through_occasion_forms(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->post(route('admin.occasions.store'), [
            'name' => 'Safe occasion',
            'slug' => 'safe-occasion',
            'status' => 'active',
            'role' => 'owner',
        ])->assertRedirect();

        $this->assertSame(UserRole::Owner, $admin->fresh()?->role);
    }
}
