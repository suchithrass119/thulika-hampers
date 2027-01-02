# M003: Production Homepage

2 January 2027. **Status: APPROVED FOR LOCAL DEVELOPMENT.** M004 has not started.

The owner visually approved this homepage. Design A is the official visual foundation for later customer-facing modules. The approved design must not change without the owner's permission. See `M003-APPROVAL.md`.

The owner approved Design A as the visual direction. In the earlier design files this direction is named **Timeless Luxury**. The approval message used the name **Timeless Elegance**. The homepage keeps the approved Design A identity: ivory paper, deep burgundy, Playfair Display, Manrope, the Brush logo, the Design A hero, navigation and product cards.

## Local address

[http://thulika.localhost/](http://thulika.localhost/)

Apache serves `public/` only. After frontend edits, run `npm run build`. Designs B–F remain at `/dev/design-system/` on this local site only.

## What the homepage now contains

- Sample-data marker and announcement bar
- Design A hero, branding and responsive navigation
- Shop by occasion, including a sample baby occasion
- Featured hampers and bestsellers, both marked as samples
- Build-your-own hamper invitation
- Personalised gifting preview. A typed name stays in the browser
- Birthday, anniversary, wedding, baby and festive collection sections
- Corporate gifting banner
- Custom hamper enquiry preview. It does not collect a name, phone number, email or address, and nothing is sent or stored
- Brand story and “Why choose Thulika Hampers” notes. These are design notes, not customer claims
- Gallery and premium footer
- Contact and social placeholders. No telephone number, street address, email or social URL was invented
- Search and bag drawers from the existing Design A components

Customer reviews from the Design A preview were not carried onto the official homepage.

## Architecture

The homepage reads view objects from `HomepageSource`. Local and testing use `App\Modules\Content\Homepage\Mock\HomepageSource`. Production refuses sample data and shows a closed storefront. The catalogue database and order management are not part of this milestone.

Reusable Blade components live in `resources/views/components/storefront/`. Shared tokens remain in `resources/css/tokens.css`. Homepage layout rules are in `resources/css/homepage.css`. Design previews do not load that file.

## Static export

A separate Design A package was prepared and **not published**:

- Folder: `deploy/homepage-design-a`
- ZIP: `deploy/thulikahampers-homepage-design-a.zip`
- Command: `php scripts/export-homepage-demo.php`

`/deploy` is ignored by Git. The existing A–F package, export script and InfinityFree deploy scripts were left in place. The public demonstration was not replaced.

The export rewrites local addresses, copies public assets only, and refuses PHP, `.env`, Git metadata and localhost references. `robots.txt` disallows all crawlers.

## Performance, measured on this Ubuntu host

Chrome headless, `http://thulika.localhost/`, 2 January 2027:

| Measure | Result |
| --- | --- |
| DOMContentLoaded | 219 ms |
| Load | 223 ms |
| First contentful paint | 184 ms |
| Layout shift | 0 |
| Transferred resources | 20 requests, 390,062 bytes |
| Homepage HTML, static export | 80,659 bytes |
| `app.css` | 59,161 bytes (11,595 gzip) |
| `homepage.css` | 2,655 bytes (1,000 gzip) |
| Homepage JavaScript | `app.js` 669 bytes plus `components-*.js` 77,026 bytes (25,662 gzip). Motion loads later, only when needed and only if reduced motion is not requested |

Hero and product photographs use the existing responsive AVIF, WebP and JPEG pipeline. Below-the-fold images are lazy-loaded.

## Portability

The homepage is Blade, CSS and JavaScript. No machine path is stored in source. Ubuntu and Windows setup is unchanged. `php scripts/check-portability.php` passed. `node scripts/verify-homepage.mjs` needs a local Chrome or Chromium; set `CHROME_PATH` if the binary is not `google-chrome`.

## Rollback

1. Revert the M003 commit, or restore `app/Modules/Content/routes.php` so `/` again serves the holding page.
2. Run `npm run build` if CSS or JavaScript changed.
3. The unused holding view remains at `resources/views/storefront/holding.blade.php`.
4. Designs B–F previews were not deleted.
5. The public demonstration is left unchanged. InfinityFree work is deferred.

## Outstanding limitations

- SF-010 remains a release blocker. PHP 8.2 is local-development only.
- Production PHP and Laravel compatibility have not been verified.
- Windows runtime of the homepage in XAMPP, Laragon or Windows browsers has not been tested.
- Photographs are placeholders. `occasion-baby` is only 441px wide.
- Products, prices and availability are sample data and stay marked.
- Contact, social, reviews and delivery details remain placeholders.
- Production still shows a closed storefront.
- Search-engine indexing remains blocked.

## Not done in M003

- Product catalogue pages, database products, checkout or orders
- Real contact details, social links, reviews or delivery promises
- Public replacement of the current demonstration
- Search-engine indexing
- Windows runtime of the homepage in XAMPP or Laragon
