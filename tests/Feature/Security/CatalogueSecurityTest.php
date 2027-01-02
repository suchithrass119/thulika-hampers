<?php

namespace Tests\Feature\Security;

use App\Models\User;
use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Customers\Enums\UserRole;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CatalogueSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_stored_product_names_are_escaped_on_the_shop(): void
    {
        $product = $this->publishedProduct('xss-hamper', '<script>alert(1)</script>');

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);

        $this->get(route('shop.show', $product->slug))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_duplicate_sku_and_invalid_discount_are_rejected(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)->from(route('admin.products.create'))->post(route('admin.products.store'), $this->productPayload([
            'sku' => 'TH-MID-001',
            'slug' => 'duplicate-sku',
        ]))->assertRedirect(route('admin.products.create'))->assertSessionHasErrors('sku');

        $this->actingAs($admin)->from(route('admin.products.create'))->post(route('admin.products.store'), $this->productPayload([
            'sku' => 'TH-NEW-009',
            'slug' => 'bad-discount',
            'price' => '2000',
            'compare_at' => '1500',
        ]))->assertRedirect(route('admin.products.create'))->assertSessionHasErrors('compare_at');
    }

    public function test_customer_cannot_create_products_or_change_role(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->post(route('admin.products.store'), $this->productPayload([
            'sku' => 'TH-HACK-1',
            'slug' => 'hacked-hamper',
            'role' => 'owner',
        ]))->assertForbidden();

        $this->assertDatabaseMissing('products', ['slug' => 'hacked-hamper']);
        $this->assertSame(UserRole::Customer, $customer->fresh()?->role);
    }

    public function test_draft_product_images_are_not_public(): void
    {
        $product = $this->publishedProduct('draft-photo', 'Draft photo hamper');
        $product->status = ProductStatus::Draft;
        $product->save();
        $image = $product->images()->first();

        if ($image === null) {
            $admin = User::factory()->administrator()->create();
            $path = resource_path('images/storefront/product-midnight.jpg');
            $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
                'image' => new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true),
                'alt_text' => 'Hidden photograph',
            ])->assertRedirect();
            $image = $product->images()->latest('id')->first();
        }

        $this->assertNotNull($image);
        $this->post(route('logout'));
        $this->get($image->url('card'))->assertNotFound();
    }

    public function test_image_delete_rejects_another_products_image(): void
    {
        $admin = User::factory()->administrator()->create();
        $first = Product::query()->where('slug', 'midnight-keepsake')->firstOrFail();
        $second = Product::query()->where('slug', 'rose-reverie')->firstOrFail();
        $image = $second->images()->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.products.images.destroy', [$first, $image]))
            ->assertNotFound();

        $this->assertTrue(ProductImage::query()->whereKey($image->id)->exists());
    }

    public function test_circular_category_parents_are_rejected(): void
    {
        $admin = User::factory()->administrator()->create();
        $parent = Category::query()->where('slug', 'birthday')->firstOrFail();

        $child = new Category;
        $child->name = 'Birthday boxes';
        $child->slug = 'birthday-boxes';
        $child->status = CategoryStatus::Active;
        $child->parent_id = $parent->id;
        $child->save();

        $this->actingAs($admin)->from(route('admin.categories.edit', $parent))->put(route('admin.categories.update', $parent), [
            'name' => $parent->name,
            'slug' => $parent->slug,
            'status' => 'active',
            'parent_id' => $child->id,
        ])->assertRedirect(route('admin.categories.edit', $parent))->assertSessionHasErrors('parent_id');
    }

    public function test_category_with_products_cannot_be_archived(): void
    {
        $admin = User::factory()->administrator()->create();
        $category = Category::query()->where('slug', 'luxury')->firstOrFail();

        $this->actingAs($admin)->from(route('admin.categories.index'))
            ->post(route('admin.categories.archive', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('status');

        $this->assertSame(CategoryStatus::Active, $category->fresh()?->status);
    }

    public function test_php_disguised_as_jpeg_is_rejected(): void
    {
        $admin = User::factory()->administrator()->create();
        $product = Product::query()->where('slug', 'midnight-keepsake')->firstOrFail();
        $path = sys_get_temp_dir().'/thulika-fake.jpg';
        file_put_contents($path, "<?php echo 'no';");

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'image' => new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true),
            'alt_text' => 'Disguised script',
        ])->assertSessionHasErrors('image');

        @unlink($path);
    }

    public function test_shop_and_admin_are_closed_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('/shop')->assertNotFound();
        $this->get('/login')->assertNotFound();
        $this->get('/admin')->assertNotFound();
        $this->get('/media/01ARZ3NDEKTSV4RRFFQ69G5FAV/card')->assertNotFound();
    }

    public function test_mass_assignment_cannot_set_price_or_role(): void
    {
        $user = User::factory()->create();

        try {
            $user->fill(['role' => 'owner', 'is_active' => false]);
            $this->fail('Role and active flags must not be mass assignable.');
        } catch (MassAssignmentException) {
            $this->assertSame(UserRole::Customer, $user->fresh()?->role);
        }

        $variant = ProductVariant::query()->where('sku', 'TH-MID-001')->firstOrFail();

        try {
            $variant->fill(['price_paise' => 1, 'stock_on_hand' => 0]);
            $this->fail('Price and stock must not be mass assignable.');
        } catch (MassAssignmentException) {
            $this->assertSame(345000, $variant->fresh()?->price_paise);
        }
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Security Hamper',
            'slug' => 'security-hamper',
            'summary' => 'Created in a test.',
            'description' => 'Plain text description.',
            'sku' => 'TH-SEC-100',
            'price' => '1999',
            'stock' => 4,
            'status' => 'draft',
        ], $overrides);
    }

    private function publishedProduct(string $slug, string $name): Product
    {
        $product = new Product;
        $product->name = $name;
        $product->slug = $slug;
        $product->summary = 'Security test';
        $product->status = ProductStatus::Active;
        $product->is_demo = true;
        $product->save();

        $variant = new ProductVariant;
        $variant->product_id = $product->id;
        $variant->sku = strtoupper(str_replace('-', '', $slug));
        $variant->price_paise = 10000;
        $variant->stock_on_hand = 2;
        $variant->is_default = true;
        $variant->save();

        return $product->fresh(['images']) ?? $product;
    }
}
