# M002.1: Additional Design Exploration

31 December 2026. **Status: Design A was later approved for M003 and is the official visual foundation.** Designs B–F remain available as local previews. The approved Design A homepage must not change without the owner's permission.

## How to view

Open the permanent local Apache address. These pages exist only when `APP_ENV` is `local` or `testing`. `php artisan serve` remains optional for troubleshooting.

| Page | Address |
| --- | --- |
| Compare all six | http://thulika.localhost/dev/design-system/compare |
| A. Timeless Luxury | http://thulika.localhost/dev/design-system/preview/timeless |
| B. Romantic Boutique | http://thulika.localhost/dev/design-system/preview/romantic |
| C. Contemporary Artisan | http://thulika.localhost/dev/design-system/preview/artisan |
| D. Royal Botanical Luxury | http://thulika.localhost/dev/design-system/preview/royal |
| E. Modern Minimalist Luxury | http://thulika.localhost/dev/design-system/preview/minimal |
| F. Enchanted Floral Boutique | http://thulika.localhost/dev/design-system/preview/enchanted |

Screenshots of all six concepts are in [DESIGN-PREVIEWS.md](DESIGN-PREVIEWS.md).

- The **Switch design** button in the lower left moves between designs.
- Add `?view=clean`, or choose **Hide this**, to see a page with no review controls.
- The original showcase is unchanged at `/dev/design-system?direction=timeless` (or `romantic`, `artisan`), apart from one added link to the comparison. `/dev/design-system?direction=royal` also opens D.

## The six concepts

| | Concept | Idea | Palette | Type | Logo |
| --- | --- | --- | --- | --- | --- |
| A | Timeless Luxury | A stationer's calm | Ivory, burgundy, champagne | Playfair Display, Manrope | Brushstroke |
| B | Romantic Boutique | A florist's window | Cream, wine, blush | Cormorant Garamond, Playfair Display, Manrope, Allura | Ribbon Bow |
| C | Contemporary Artisan | A maker's table | Sage, ivory, charcoal | Fraunces, DM Sans | Gift Note |
| D | Royal Botanical Luxury | A palace orangery after dark | #163D32, #244D40, #B89A65, #F8F3E9, #242824 | Bodoni Moda, Jost | Laurel Crest |
| E | Modern Minimalist Luxury | A quiet gallery | #FCFAF7, #E7DED2, #A69888, #252525, #C5AE87 | Instrument Serif, Instrument Sans | Folded Corner |
| F | Enchanted Floral Boutique | A garden at first light | #FFF9F2, #D9A8B5, #C6B6D8, #BCA174, #58374F | Newsreader, Figtree, Mrs Saint Delafield | Rose Signature |

A, B and C share one set of components with different styling. D, E and F each have their own markup and stylesheet. The standalone previews of A, B and C reuse their original hero, header, cards and footer; the sections between them are a simple shared arrangement added so that all six can be compared as homepages.

## How they differ

| | A | B | C | D | E | F |
| --- | --- | --- | --- | --- | --- | --- |
| Composition | Editorial, wide margins | Centred, soft | Asymmetric collage | Ceremonial, alternating emerald and ivory rooms | Asymmetric 12-column grid, large whitespace | Flowing, centred, drifting shapes |
| Navigation | Links, centred logo, icons | Logo above a row of links | Logo left, links beside it | Split capitals either side of the crest | Four text links, "Bag" as a word | Floating translucent pill |
| Hero | Full-bleed photo, text low left | Bouquet left, text right, ribbon | Overlapping prints on sage paper | Gilded frame, arched portrait | Oversized type over an offset photo | Words floating between petal-shaped photos |
| Product card | Hairline frame | Arched photo | Offset paper block | Framed reliquary with cut corners and gold seal | Borderless, staggered sizes | Story chapter with an overlapping page |
| Occasions | Captions on photos | Ovals | Offset captions | Tall panels that widen on hover | Typographic index with a changing photo | Stepping stones on a winding path |
| Decoration | Fine gold rules | Flourishes, satin ribbon | Brush marks, paper grain | Engraved botanicals, double gold borders | None | Watercolour roses, petals |
| Motion | Uncover and rise | Flowing ribbon | Uncover and rise | Slow curtain, drawn gold line | Masked type, sideways wipe, crossfade | Blur-in bloom, gentle drift, falling petals |
| Mobile menu | Left drawer | Left drawer | Left drawer | Full-screen centred | Drop-down sheet | Bottom sheet |
| Mobile layout | Stacked | Stacked | Collage above text | Swipeable product row | Index with thumbnails | Staggered two-column path |
| Footer | Shared columns | Shared columns | Shared columns | Centred crest and columns | Giant wordmark | Curved pastel band with watercolour |

## Interactions in the previews

Bag, wishlist, menus, testimonial switching, hamper choices and a live personalisation preview all work in the browser only. Nothing is stored. Buttons for pages that do not exist yet say so.

## Sample content

Every product, price, figure, story and testimonial is invented (`app/Modules/DesignSystem/ConceptCatalog.php`). Each page says so beside the products, and beside the testimonials. D, E and F repeat it in the footer. The black review banner at the top was removed earlier at the owner's request, so no banner was added back.

## Imagery

All photographs are **placeholders**: 55 CC0 images in `resources/images/concepts`, listed in `IMAGE-CREDITS.md`. Logos and botanical artwork are original.

Known limits of the free sources:

- Most sources are 960px wide, which is soft for full-width use on large screens.
- Few suitable luxury gift photographs exist under CC0, so several gift images are recoloured composites of one photograph.
- The watercolour and engraved artwork is generated by code. Commissioned illustration would be richer.

### Specifications for final photography

| Use | Minimum size | Ratio | Notes |
| --- | --- | --- | --- |
| Hero | 2400 × 1600, plus 1200 × 1500 for phones | 3:2 and 4:5 | Keep the subject clear of the text area |
| Product | 1600 × 2000 | 4:5 | Same backdrop and light for the whole range, plus one detail shot |
| Occasion | 1600 × 2000 | 4:5 | Subject centred for round and arched crops |
| Story, corporate, gallery | 2400 × 1350 | 16:9 or 21:9 | |
| Illustration (D, F) | SVG for D; 2000px transparent PNG for F | | Original or licensed for commercial use |

Deliver sRGB JPEG or PNG with no third-party logos. Save over the same file name and run `composer images`.

## Results

| Check | Result |
| --- | --- |
| PHPUnit, including all earlier tests | 56 passed, 2217 assertions |
| Pint, Larastan level 8 | Pass |
| Browser checks, `scripts/verify-concepts.mjs` | 338 of 338 |
| Responsive: D, E, F at 320, 375, 390, 768, 1024, 1440, 1920; A, B, C and comparison at 390 and 1440 | 193 of 193 |
| Accessibility: axe-core WCAG 2.2 AA at 320, 390, 768, 1440 and with menus open | 26 of 26 audits clean |
| Interaction: bag, wishlist, menus, switcher, personalisation, reduced motion | 57 of 57 |
| CSP, console and outside requests | 62 of 62 |
| Original checks for A, B and C | 266 of 266 |
| Production build | Pass |

### Performance

First load in Chrome with an empty cache. The development server does not compress, so real transfer would be lower.

| Concept | 390px | 1440px |
| --- | --- | --- |
| D | 404 KB, 18 requests | 641 KB, 26 requests |
| E | 314 KB, 16 requests | 629 KB, 29 requests |
| F | 530 KB, 20 requests | 530 KB, 23 requests |

Styles are about 11 KB compressed per concept and scripts about 27 KB. Motion in D, E and F is CSS only, so GSAP is not loaded. Each concept downloads only its own fonts. F is heaviest because of the Newsreader font (about 120 KB) and watercolour artwork.

## Security

See the M002.1 gate record in `SECURITY-FINDINGS.md`.

## Not verified

Firefox, Safari, real phones and touch hardware, screen readers, Lighthouse, and measured contrast of text over photographs.

## Files

- Pages: `resources/views/dev/concepts/`, `resources/views/components/concept-page.blade.php`
- Styles: `resources/css/concepts/`
- Script: `resources/js/concepts/preview.js`
- PHP: `Concept`, `ConceptCatalog`, `CompareController`, `PreviewController` in `app/Modules/DesignSystem`
- Artwork: `public/brand/{royal,minimal,enchanted}-*`, `resources/images/art`, `resources/images/concepts`, `public/images/compare`
- Tools: `scripts/verify-concepts.mjs`, `scripts/brand/build-concept-logos.py`, `scripts/brand/build-concept-art.py`

Screenshots from the checks are in `.tools/concepts/` on the development machine and are not committed. Rerun `node scripts/verify-concepts.mjs` to recreate them.
