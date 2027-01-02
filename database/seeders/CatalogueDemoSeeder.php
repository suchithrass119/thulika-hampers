<?php

namespace Database\Seeders;

use App\Modules\Catalog\Enums\CategoryStatus;
use App\Modules\Catalog\Enums\CollectionType;
use App\Modules\Catalog\Enums\ProductStatus;
use App\Modules\Catalog\Enums\RecordStatus;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Catalog\Services\ImageService;
use App\Modules\Inventory\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class CatalogueDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demonstration catalogue data cannot be seeded in production.');
        }

        $images = app(ImageService::class);
        $inventory = app(InventoryService::class);

        $categories = [];
        foreach ([
            'birthday' => 'Birthday',
            'anniversary' => 'Anniversary',
            'wedding' => 'Wedding',
            'baby' => 'Baby',
            'corporate' => 'Corporate',
            'festive' => 'Festive',
            'personalized' => 'Personalized',
            'luxury' => 'Luxury',
            'chocolate' => 'Chocolate',
            'custom-hampers' => 'Custom hampers',
        ] as $slug => $name) {
            $category = new Category;
            $category->name = $name;
            $category->slug = $slug;
            $category->description = 'Sample '.$name.' category for local demonstration.';
            $category->sort_order = count($categories);
            $category->status = CategoryStatus::Active;
            $category->image_key = match ($slug) {
                'birthday' => 'occasion-birthday',
                'anniversary' => 'occasion-anniversary',
                'wedding' => 'occasion-wedding',
                'baby' => 'occasion-baby',
                'festive' => 'occasion-festival',
                default => 'occasion-birthday',
            };
            $category->image_alt = $name.' sample photograph';
            $category->save();
            $categories[$slug] = $category;
        }

        $occasions = [];
        foreach ([
            ['birthday', 'Birthdays', 'For another year of them', 'occasion-birthday', 'Hands holding a rose-coloured gift box with a satin bow'],
            ['wedding', 'Weddings', 'For the two of them', 'occasion-wedding', 'Bouquet of ivory and coral roses held against a burgundy dress'],
            ['anniversary', 'Anniversaries', 'For all the years since', 'occasion-anniversary', 'Boxes of deep red roses tied with ribbon in low light'],
            ['festival', 'Festivals', 'For a house full of light', 'occasion-festival', 'Open hand beside a lit oil lamp, with golden lights behind'],
            ['baby', 'Baby', 'A first gift, wrapped with care', 'occasion-baby', 'A pair of small baby shoes'],
        ] as $order => $row) {
            $occasion = new Occasion;
            $occasion->name = $row[1];
            $occasion->slug = $row[0];
            $occasion->tagline = $row[2];
            $occasion->image_key = $row[3];
            $occasion->image_alt = $row[4];
            $occasion->sort_order = $order;
            $occasion->status = RecordStatus::Active;
            $occasion->is_active = true;
            $occasion->save();
            $occasions[$row[0]] = $occasion;
        }

        $collections = [];
        foreach ([
            ['bestsellers', 'Curated bestsellers', 'A curated demonstration edit, not sales figures', 'occasion-birthday', 'Sample curated edit'],
            ['birthday', 'Birthday hampers', 'Sample birthday selection', 'occasion-birthday', 'Hands holding a rose-coloured gift box with a satin bow'],
            ['anniversary', 'Anniversary hampers', 'Sample anniversary selection', 'occasion-anniversary', 'Boxes of deep red roses tied with ribbon in low light'],
            ['wedding', 'Wedding hampers', 'Sample wedding selection', 'occasion-wedding', 'Bouquet of ivory and coral roses held against a burgundy dress'],
            ['baby', 'Baby hampers', 'Sample baby selection', 'occasion-baby', 'A pair of small baby shoes'],
            ['festival', 'Festive collections', 'Sample festive selection', 'occasion-festival', 'Open hand beside a lit oil lamp, with golden lights behind'],
        ] as $order => $row) {
            $collection = new Collection;
            $collection->name = $row[1];
            $collection->slug = $row[0];
            $collection->type = CollectionType::Curated;
            $collection->tagline = $row[2];
            $collection->image_key = $row[3];
            $collection->image_alt = $row[4];
            $collection->sort_order = $order;
            $collection->status = RecordStatus::Active;
            $collection->is_active = true;
            $collection->is_demo = true;
            $collection->save();
            $collections[$row[0]] = $collection;
        }

        $products = [
            ['midnight-keepsake', 'The Midnight Keepsake', 'A black linen box, closed with champagne satin.', 'TH-MID-001', 345000, null, 8, true, false, 'product-midnight.jpg', 'product-midnight-detail.jpg', 'Black gift box tied with a wide champagne satin ribbon', ['luxury', 'birthday'], ['birthday'], ['bestsellers', 'birthday']],
            ['rose-reverie', 'Rose Reverie', 'Garden roses, cut that morning and boxed by hand.', 'TH-ROS-002', 285000, 325000, 2, true, true, 'product-rose.jpg', 'product-rose-detail.jpg', 'Open keepsake box filled with pink and ivory roses', ['luxury', 'anniversary'], ['anniversary'], ['bestsellers', 'anniversary']],
            ['quiet-evening', 'A Quiet Evening', 'Two slow-burning candles for an unhurried night.', 'TH-CAN-003', 192000, null, 5, true, false, 'product-candle.jpg', 'product-candle-detail.jpg', 'Two glass jar candles, one lit, on dark wood', ['personalized'], ['festival'], ['bestsellers', 'festival']],
            ['blush-parcel', 'The Blush Parcel', 'Small, soft and tied with twine. For saying thank you.', 'TH-BLU-004', 124000, null, 0, false, false, 'product-blush.jpg', 'product-blush-detail.jpg', 'Small kraft parcel with blush ribbon and a twine bow', ['chocolate', 'baby'], ['baby'], ['baby']],
        ];

        foreach ($products as $order => $row) {
            $product = new Product;
            $product->name = $row[1];
            $product->slug = $row[0];
            $product->summary = $row[2];
            $product->description = $row[2].' This is demonstration data, not live inventory.';
            $product->status = ProductStatus::Active;
            $product->is_featured = $row[7];
            $product->is_customizable = $row[8];
            $product->is_demo = true;
            $product->sort_order = $order;
            $product->save();

            $variant = new ProductVariant;
            $variant->product_id = $product->id;
            $variant->sku = $row[3];
            $variant->name = 'Default';
            $variant->price_paise = $row[4];
            $variant->compare_at_paise = $row[5];
            $variant->made_to_order = $row[0] === 'quiet-evening';
            $variant->track_stock = ! $variant->made_to_order;
            $variant->is_default = true;
            $variant->is_active = true;
            $variant->save();
            $inventory->setStock($variant, $row[6], null, 'opening', 'Demonstration stock');

            foreach ([$row[9], $row[10]] as $photo) {
                $path = resource_path('images/storefront/'.$photo);
                $images->storeForProduct($product, new UploadedFile($path, $photo, 'image/jpeg', null, true), $row[11]);
            }

            $product->categories()->sync(array_map(fn (string $slug): int => $categories[$slug]->id, $row[12]));
            $product->occasions()->sync(array_map(fn (string $slug): int => $occasions[$slug]->id, $row[13]));
            $product->collections()->sync(array_map(fn (string $slug): int => $collections[$slug]->id, $row[14]));
        }
    }
}
