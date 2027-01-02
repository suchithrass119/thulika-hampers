<?php

namespace App\Modules\Content\Homepage\Mock;

use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Content\Homepage\HomepageContent;
use App\Modules\Content\Homepage\HomepageSource as HomepageSourceContract;
use App\Modules\DesignSystem\SampleCatalog;
use RuntimeException;

/**
 * SAMPLE DATA for the local and testing homepage. Never used in production.
 */
final class HomepageSource implements HomepageSourceContract
{
    public function content(): HomepageContent
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Sample homepage data cannot be used in production.');
        }

        $products = SampleCatalog::products();

        return new HomepageContent(
            announcement: 'Sample catalogue. Every gift shown here is demonstration content.',
            title: 'Thulika Hampers | Thoughtfully Curated. Beautifully Gifted.',
            description: 'A Design A homepage for Thulika Hampers. Sample products and prices. No registration, checkout or order submission.',
            occasions: [
                ...SampleCatalog::occasions(),
                new OccasionCard('baby', 'Baby', 'A first gift, wrapped with care', 'occasion-baby', 'A pair of small baby shoes'),
            ],
            featured: $products,
            bestsellers: [...array_reverse($products)],
            collections: [
                new OccasionCard('birthday', 'Birthday hampers', 'Sample birthday selection', 'occasion-birthday', 'Hands holding a rose-coloured gift box with a satin bow'),
                new OccasionCard('anniversary', 'Anniversary hampers', 'Sample anniversary selection', 'occasion-anniversary', 'Boxes of deep red roses tied with ribbon in low light'),
                new OccasionCard('wedding', 'Wedding hampers', 'Sample wedding selection', 'occasion-wedding', 'Bouquet of ivory and coral roses held against a burgundy dress'),
                new OccasionCard('baby', 'Baby hampers', 'Sample baby selection', 'occasion-baby', 'A pair of small baby shoes'),
                new OccasionCard('festival', 'Festive collections', 'Sample festive selection', 'occasion-festival', 'Open hand beside a lit oil lamp, with golden lights behind'),
            ],
            reasons: [
                ['title' => 'Chosen with care', 'text' => 'Each sample hamper is composed as a single gift, with paper, ribbon and a note kept at the centre.'],
                ['title' => 'Wrapped by hand', 'text' => 'The approved Design A presentation treats wrapping as part of the gift, not as packaging added later.'],
                ['title' => 'Clear sample pricing', 'text' => 'Every product and price on this page is marked as sample data until the catalogue is approved.'],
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
            sampleData: true,
        );
    }
}
