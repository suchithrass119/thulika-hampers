<?php

namespace App\Modules\Content\Homepage;

use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Services\CataloguePresenter;
use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Catalog\ViewModels\ProductCard;

final class DatabaseHomepageSource implements HomepageSource
{
    public function __construct(private readonly CataloguePresenter $presenter) {}

    public function content(): HomepageContent
    {
        $occasions = Occasion::query()->publiclyVisible()->with('primaryImage')->orderBy('sort_order')->get()
            ->map(fn (Occasion $occasion): OccasionCard => $this->presenter->occasionCard($occasion))
            ->values()
            ->all();

        $featured = Product::query()->published()->where('is_featured', true)
            ->with(['defaultVariant', 'images', 'primaryImage'])
            ->orderBy('sort_order')
            ->limit(4)
            ->get()
            ->map(fn (Product $product): ProductCard => $this->presenter->productCard($product))
            ->values()
            ->all();

        $bestsellersCollection = Collection::query()->publiclyVisible()->where('slug', 'bestsellers')->first();
        $bestsellers = $bestsellersCollection === null
            ? []
            : $bestsellersCollection->products()->published()->with(['defaultVariant', 'images', 'primaryImage'])->limit(4)->get()
                ->map(fn (Product $product): ProductCard => $this->presenter->productCard($product))
                ->values()
                ->all();

        $collections = Collection::query()
            ->publiclyVisible()
            ->with('primaryImage')
            ->where('slug', '!=', 'bestsellers')
            ->orderBy('sort_order')
            ->limit(5)
            ->get()
            ->map(fn (Collection $collection): OccasionCard => $this->presenter->collectionCard($collection))
            ->values()
            ->all();

        $sample = Product::query()->published()->where('is_demo', true)->exists();

        return new HomepageContent(
            announcement: $sample
                ? 'Sample catalogue. Every gift shown here is demonstration content.'
                : 'Development catalogue. Checkout is not open yet.',
            title: 'Thulika Hampers | Thoughtfully Curated. Beautifully Gifted.',
            description: 'A Design A homepage for Thulika Hampers. Sample products and prices. No registration, checkout or order submission.',
            occasions: [...$occasions],
            featured: [...$featured],
            bestsellers: [...$bestsellers],
            collections: [...$collections],
            reasons: [
                ['title' => 'Chosen with care', 'text' => 'Each hamper is composed as a single gift, with paper, ribbon and a note kept at the centre.'],
                ['title' => 'Wrapped by hand', 'text' => 'The approved Design A presentation treats wrapping as part of the gift, not as packaging added later.'],
                ['title' => 'Clear sample pricing', 'text' => 'Demonstration products and prices stay marked until the catalogue is approved.'],
            ],
            hamperSteps: [
                ['name' => 'Choose the box', 'note' => 'Linen, walnut or keepsake tin'],
                ['name' => 'Fill it with favourites', 'note' => 'Teas, candles, sweets and flowers'],
                ['name' => 'Tie your ribbon', 'note' => 'Satin, velvet or hand-dyed silk'],
                ['name' => 'Add your words', 'note' => 'Written by hand on cotton paper'],
            ],
            gallery: [
                ['image' => 'gallery-garden', 'alt' => 'Gift box among garden flowers'],
                ['image' => 'story-atelier', 'alt' => 'Hands wrapping a gift'],
                ['image' => 'story-pen', 'alt' => 'Fountain pen writing on paper'],
                ['image' => 'gallery-peonies', 'alt' => 'Bouquet of peonies and roses'],
            ],
            sampleData: $sample,
        );
    }
}
