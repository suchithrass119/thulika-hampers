<?php

namespace App\Modules\DesignSystem;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Catalog\ViewModels\ProductCard;

/**
 * SAMPLE DATA for the homepage previews. Products, prices, people and quotes
 * are invented and never used by the shop.
 *
 * @phpstan-type Content array{
 *     announcement: string,
 *     products: list<ProductCard>,
 *     stories: array<string, string>,
 *     occasions: list<OccasionCard>,
 *     testimonials: list<array{quote: string, name: string, detail: string}>,
 *     gallery: list<array{image: string, alt: string}>,
 *     hamper: list<array{name: string, note: string}>,
 *     catalog: string
 * }
 */
final class ConceptCatalog
{
    /** @return Content */
    public static function for(Concept $concept): array
    {
        $products = match ($concept) {
            Concept::Royal => [
                self::product('emerald-heirloom', 'The Emerald Heirloom', 'Truffles, oud candle and a brass keepsake.', 5800, 'd-gift', 'Emerald gift box tied with a gold ribbon and twine', 'Signature'),
                self::product('cocoa-atelier', 'Cocoa Atelier', 'Single-origin dark chocolate, hand tempered.', 2650, 'd-chocolate', 'Stack of dark chocolate pieces on a dark table'),
                self::product('palace-roses', 'Palace Roses', 'Two dozen crimson roses in a lacquered box.', 4200, 'd-roses', 'Deep red roses against dark green leaves', 'Limited'),
                self::product('imperial-leaf', 'Imperial Leaf', 'Cast-iron pot and three first-flush teas.', 3900, 'd-tea', 'Cast-iron teapot filled with loose leaf tea'),
            ],
            Concept::Minimal => [
                self::product('object-one', 'Object No. 1', 'Candle, linen and a ceramic cup.', 3400, 'e-gift', 'Ivory gift box tied with taupe ribbon and twine', 'New'),
                self::product('still-light', 'Still Light', 'Three beeswax pillars on a stone tray.', 2200, 'e-candle', 'Three ivory pillar candles in soft light'),
                self::product('morning-leaf', 'Morning Leaf', 'Jasmine green tea and a porcelain bowl.', 1850, 'e-tea', 'Hand holding a bowl of jasmine tea'),
                self::product('quiet-form', 'Quiet Form', 'Hand-thrown vase with dried grasses.', 2600, 'e-vase', 'Small ceramic vase holding dried grasses'),
            ],
            Concept::Enchanted => [
                self::product('first-light', 'First Light', 'Rose tea, honey and a linen sachet.', 2950, 'f-gift', 'Ivory gift box tied with plum ribbon on a blush background', 'Loved'),
                self::product('garden-promise', 'The Garden Promise', 'Blush and ivory roses in a keepsake tray.', 3250, 'f-roses', 'Keepsake tray filled with pink and ivory roses'),
                self::product('lilac-hour', 'Lilac Hour', 'Lavender candle, bath salts and silk ribbon.', 2400, 'f-gift2', 'Ivory gift box tied with lavender ribbon'),
                self::product('sugared-petals', 'Sugared Petals', 'Twelve rose and pistachio macarons.', 1600, 'f-macarons', 'Stack of pastel macarons'),
            ],
            default => SampleCatalog::products(),
        };

        return [
            'announcement' => match ($concept) {
                Concept::Royal => 'Complimentary hand-gilded wrapping on every order this season',
                Concept::Minimal => 'Free delivery on orders over ₹3,000',
                Concept::Enchanted => 'Spring boxes are in bloom. Each one carries a handwritten wish.',
                default => 'Every gift leaves with a handwritten note',
            },
            'products' => $products,
            'stories' => [
                'first-light' => 'For the friend who always calls before sunrise.',
                'garden-promise' => 'For a promise kept quietly, year after year.',
                'lilac-hour' => 'For someone who deserves one slow evening.',
                'sugared-petals' => 'For the sweetest kind of surprise.',
            ],
            'occasions' => match ($concept) {
                Concept::Royal => [
                    new OccasionCard('birthday', 'Birthdays', 'A year worth honouring', 'd-birthday', 'Hands presenting a gift box with a gold bow'),
                    new OccasionCard('wedding', 'Weddings', 'For vows and heirlooms', 'd-wedding', 'Bride holding a bouquet of ivory roses'),
                    new OccasionCard('anniversary', 'Anniversaries', 'Devotion, remembered', 'd-anniversary', 'Boxes of red roses tied with ribbon'),
                    new OccasionCard('festival', 'Festivals', 'Light for every home', 'd-festival', 'A lit clay oil lamp glowing in the dark'),
                ],
                Concept::Minimal => [
                    new OccasionCard('birthday', 'Birthday', '12 gifts', 'e-birthday', 'Chocolate cake with a single candle'),
                    new OccasionCard('wedding', 'Wedding', '18 gifts', 'e-wedding', 'Two wedding rings on pale linen'),
                    new OccasionCard('anniversary', 'Anniversary', '9 gifts', 'e-anniversary', 'A lit candle on a wooden table'),
                    new OccasionCard('home', 'New home', '14 gifts', 'e-home', 'White ceramic jug in window light'),
                ],
                Concept::Enchanted => [
                    new OccasionCard('birthday', 'Birthdays', 'Make a wish', 'f-birthday', 'Pink macarons beside fresh roses'),
                    new OccasionCard('wedding', 'Weddings', 'Once upon a forever', 'f-wedding', 'Bridal bouquet of blush roses'),
                    new OccasionCard('anniversary', 'Anniversaries', 'Still choosing you', 'f-anniversary', 'Two hands held together'),
                    new OccasionCard('thanks', 'Thank you', 'A little gratitude', 'f-thanks', 'Letters tied with twine and small hearts'),
                ],
                default => SampleCatalog::occasions(),
            },
            'testimonials' => [
                ['quote' => 'My mother kept the box on her dresser for months. She said it was too lovely to put away.', 'name' => 'Anjali R.', 'detail' => 'Birthday gift'],
                ['quote' => 'Forty client hampers arrived on the same morning, each with the right name written by hand.', 'name' => 'Vikram S.', 'detail' => 'Corporate order'],
                ['quote' => 'I was abroad and they made it feel as though I had handed it over myself.', 'name' => 'Meera K.', 'detail' => 'Anniversary gift'],
            ],
            'gallery' => self::gallery($concept),
            'hamper' => [
                ['name' => 'Choose the box', 'note' => 'Linen, walnut or keepsake tin'],
                ['name' => 'Fill it with favourites', 'note' => 'Teas, candles, sweets and flowers'],
                ['name' => 'Tie your ribbon', 'note' => 'Satin, velvet or hand-dyed silk'],
                ['name' => 'Add your words', 'note' => 'Written by hand on cotton paper'],
            ],
            'catalog' => json_encode(array_map(fn (ProductCard $product): array => $product->forBrowser(), $products), JSON_THROW_ON_ERROR),
        ];
    }

    private static function product(string $slug, string $name, string $summary, int $rupees, string $image, string $alt, ?string $badge = null): ProductCard
    {
        return new ProductCard($slug, $name, $summary, $rupees * 100, Availability::InStock, $image, $alt, $image, badge: $badge);
    }

    /** @return list<array{image: string, alt: string}> */
    private static function gallery(Concept $concept): array
    {
        $items = match ($concept) {
            Concept::Royal => ['d-g1' => 'Gold rings catching the light', 'd-g2' => 'Rows of tall candles in the dark', 'd-g3' => 'Pale peony in low light', 'd-g4' => 'Close view of an ivory rose', 'd-g5' => 'Ivory roses resting on old paper'],
            Concept::Minimal => ['e-g1' => 'Flowers on a white chest of drawers', 'e-g2' => 'Leather notebook on a white desk', 'e-g3' => 'Candle and vase on a side table', 'e-g4' => 'Tea and small dishes on a pale table', 'e-g5' => 'Coffee and a notebook on a wooden table'],
            Concept::Enchanted => ['f-g1' => 'Soft blush roses with baby’s breath', 'f-g2' => 'Lilac peony in bloom', 'f-g3' => 'Pink and white peony', 'f-g4' => 'Bouquet of pink peonies', 'f-g5' => 'Roses in a glass vase', 'f-g6' => 'Mauve peony against soft green'],
            default => ['gallery-garden' => 'Gift box among garden flowers', 'story-atelier' => 'Hands wrapping a gift', 'story-pen' => 'Fountain pen writing on paper', 'gallery-peonies' => 'Bouquet of peonies and roses', 'product-candle' => 'Two candles on dark wood'],
        };

        return array_map(fn (string $image, string $alt): array => ['image' => $image, 'alt' => $alt], array_keys($items), $items);
    }
}
