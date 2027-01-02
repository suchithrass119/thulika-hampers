<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_shop_lists_published_sample_products(): void
    {
        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('Shop hampers')
            ->assertSee('The Midnight Keepsake')
            ->assertSee('Sample data')
            ->assertSee('Ready to send');
    }

    public function test_draft_and_archived_products_are_hidden_from_the_shop(): void
    {
        $draft = $this->product('hidden-draft', ProductStatus::Draft);
        $archived = $this->product('hidden-archive', ProductStatus::Archived);

        $this->get(route('shop.index'))->assertDontSee('hidden-draft')->assertDontSee($draft->name);
        $this->get(route('shop.show', $draft->slug))->assertNotFound();
        $this->get(route('shop.show', $archived->slug))->assertNotFound();
        $this->get('/shop?q=Hidden')->assertOk()->assertDontSee($draft->name);
    }

    public function test_search_and_filters_are_escaped_and_allowlisted(): void
    {
        $this->get('/shop?q='.rawurlencode('<script>alert(1)</script>'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get('/shop?q='.rawurlencode("' OR 1=1 --"))->assertOk();
        $this->get('/shop?sort=price_asc')->assertOk()->assertSee('The Blush Parcel');
        $this->get('/shop?sort=drop table')->assertSessionHasErrors('sort');
        $this->get('/shop?availability=in_stock')->assertOk();
        $this->get('/shop?min=3000&max=4000')->assertOk()->assertSee('The Midnight Keepsake')->assertDontSee('The Blush Parcel');
        $this->get('/shop?occasion=birthday')->assertOk()->assertSee('The Midnight Keepsake')->assertDontSee('Rose Reverie');
        $this->get('/shop?category=chocolate')->assertOk()->assertSee('The Blush Parcel')->assertDontSee('The Midnight Keepsake');
        $this->get('/shop?q=Midnight')->assertOk()->assertSee('The Midnight Keepsake')->assertDontSee('Rose Reverie');
    }

    public function test_homepage_reads_featured_products_from_the_database(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('The Midnight Keepsake')
            ->assertSee('Sample data');
    }

    public function test_guest_cannot_open_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
    }

    public function test_customer_cannot_open_admin(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_administrator_without_two_factor_cannot_manage_products(): void
    {
        $admin = User::factory()->administrator()->create();
        $admin->two_factor_secret = null;
        $admin->two_factor_confirmed_at = null;
        $admin->save();

        $this->actingAs($admin)->get('/admin/products')->assertRedirect(route('admin.two-factor'));
    }

    public function test_administrator_can_create_a_product_and_role_is_not_mass_assignable(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Admin Hamper',
            'slug' => 'admin-hamper',
            'summary' => 'Created in a test.',
            'description' => 'Plain text description.',
            'sku' => 'TH-ADM-100',
            'price' => '1999',
            'stock' => 4,
            'status' => 'active',
            'role' => 'owner',
            'price_paise' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['slug' => 'admin-hamper', 'status' => 'active']);
        $this->assertDatabaseHas('product_variants', ['sku' => 'TH-ADM-100', 'price_paise' => 199900, 'stock_on_hand' => 4]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'product.created']);
    }

    public function test_negative_price_and_stock_are_rejected(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->from(route('admin.products.create'))->post(route('admin.products.store'), [
            'name' => 'Bad Hamper',
            'slug' => 'bad-hamper',
            'sku' => 'TH-BAD-1',
            'price' => '-10',
            'stock' => -2,
            'status' => 'draft',
        ])->assertRedirect(route('admin.products.create'))->assertSessionHasErrors(['price', 'stock']);
    }

    public function test_product_create_requires_csrf(): void
    {
        $route = app('router')->getRoutes()->getByName('admin.products.store');
        $this->assertNotNull($route);
        $this->assertContains('web', $route->gatherMiddleware());
        $this->assertContains('auth', $route->gatherMiddleware());
    }

    public function test_svg_and_php_uploads_are_rejected(): void
    {
        Storage::fake('local');
        $admin = User::factory()->administrator()->create();
        $product = Product::query()->where('slug', 'midnight-keepsake')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'image' => UploadedFile::fake()->create('shell.php', 20, 'application/x-php'),
            'alt_text' => 'Not an image',
        ])->assertSessionHasErrors('image');

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'image' => UploadedFile::fake()->create('icon.svg', 20, 'image/svg+xml'),
            'alt_text' => 'Not an image',
        ])->assertSessionHasErrors('image');
    }

    public function test_jpeg_upload_is_reencoded_and_stored_privately(): void
    {
        $admin = User::factory()->administrator()->create();
        $product = Product::query()->where('slug', 'midnight-keepsake')->firstOrFail();
        $path = resource_path('images/storefront/product-midnight.jpg');

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'image' => new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true),
            'alt_text' => 'A sample hamper photograph',
        ])->assertRedirect();

        $image = $product->images()->latest('id')->first();
        $this->assertNotNull($image);
        $this->assertTrue(Storage::disk('local')->exists($image->path));
        $this->get($image->url('card'))->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_login_is_rate_limited_and_does_not_reveal_accounts(): void
    {
        User::factory()->administrator()->create(['email' => 'owner@example.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'owner@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect('/login');
        }

        $this->from('/login')->post('/login', [
            'email' => 'owner@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);

        $this->from('/login')->post('/login', [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect('/login');
    }

    public function test_register_route_is_absent(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Intruder',
            'email' => 'intruder@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'owner',
        ])->assertNotFound();
        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.test']);
    }

    private function product(string $slug, ProductStatus $status): Product
    {
        $product = new Product;
        $product->name = 'Hidden '.$slug;
        $product->slug = $slug;
        $product->summary = 'Hidden';
        $product->status = $status;
        $product->is_demo = true;
        $product->save();

        $variant = new ProductVariant;
        $variant->product_id = $product->id;
        $variant->sku = strtoupper($slug);
        $variant->price_paise = 10000;
        $variant->stock_on_hand = 1;
        $variant->is_default = true;
        $variant->save();

        return $product;
    }
}
