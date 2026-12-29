<?php

namespace App\Modules\DesignSystem;

use App\Modules\Catalog\Enums\Availability;
use App\Modules\Catalog\ViewModels\OccasionCard;
use App\Modules\Catalog\ViewModels\ProductCard;

/** SAMPLE DATA for the design showcase. Invented products and prices, never used by the shop. */
final class SampleCatalog
{
    /** @return list<ProductCard> */
    public static function products(): array
    {
        return [
            new ProductCard(
                slug: 'midnight-keepsake',
                name: 'The Midnight Keepsake',
                summary: 'A black linen box, closed with champagne satin.',
                pricePaise: 345000,
                availability: Availability::InStock,
                image: 'product-midnight',
                imageAlt: 'Black gift box tied with a wide champagne satin ribbon',
                detailImage: 'product-midnight-detail',
                badge: 'New',
            ),
            new ProductCard(
                slug: 'rose-reverie',
                name: 'Rose Reverie',
                summary: 'Garden roses, cut that morning and boxed by hand.',
                pricePaise: 285000,
                availability: Availability::LowStock,
                image: 'product-rose',
                imageAlt: 'Open keepsake box filled with pink and ivory roses',
                detailImage: 'product-rose-detail',
                previousPricePaise: 325000,
                badge: 'Save ₹400',
            ),
            new ProductCard(
                slug: 'quiet-evening',
                name: 'A Quiet Evening',
                summary: 'Two slow-burning candles for an unhurried night.',
                pricePaise: 192000,
                availability: Availability::MadeToOrder,
                image: 'product-candle',
                imageAlt: 'Two glass jar candles, one lit, on dark wood',
                detailImage: 'product-candle-detail',
            ),
            new ProductCard(
                slug: 'blush-parcel',
                name: 'The Blush Parcel',
                summary: 'Small, soft and tied with twine. For saying thank you.',
                pricePaise: 124000,
                availability: Availability::SoldOut,
                image: 'product-blush',
                imageAlt: 'Small kraft parcel with blush ribbon and a twine bow',
                detailImage: 'product-blush-detail',
            ),
        ];
    }

    /** @return list<OccasionCard> */
    public static function occasions(): array
    {
        return [
            new OccasionCard('birthday', 'Birthdays', 'For another year of them', 'occasion-birthday', 'Hands holding a rose-coloured gift box with a satin bow'),
            new OccasionCard('wedding', 'Weddings', 'For the two of them', 'occasion-wedding', 'Bouquet of ivory and coral roses held against a burgundy dress'),
            new OccasionCard('anniversary', 'Anniversaries', 'For all the years since', 'occasion-anniversary', 'Boxes of deep red roses tied with ribbon in low light'),
            new OccasionCard('festival', 'Festivals', 'For a house full of light', 'occasion-festival', 'Open hand beside a lit oil lamp, with golden lights behind'),
        ];
    }
}
