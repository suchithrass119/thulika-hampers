# M004: Visual Review

2 January 2027. Ready for the owner's review. **M004 is not approved.**

Design A remains the official visual foundation. The approved homepage layout was not redesigned. The shop uses the same ivory paper, burgundy, type, Brush logo, product cards and header tools.

Verification used Google Chrome on `http://thulika.localhost`. Screenshots are in `docs/m004-catalogue/`.

## Shop

![Shop at 1440px](m004-catalogue/shop-1440-viewport.png)

![Shop at 1920px](m004-catalogue/shop-1920-viewport.png)

![Shop at 375px](m004-catalogue/shop-375-viewport.png)

![Shop at 320px](m004-catalogue/shop-320-viewport.png)

![Filter drawer at 375px](m004-catalogue/shop-375-filters.png)

![Search for Midnight](m004-catalogue/shop-search-midnight-1440.png)

## Product page

![Midnight Keepsake at 1440px](m004-catalogue/product-midnight-1440-viewport.png)

![Midnight Keepsake at 375px](m004-catalogue/product-midnight-375.png)

## Homepage

![Homepage products from the database](m004-catalogue/home-1440-products.png)

Featured cards now link to `/shop/{slug}`. Bestsellers are labelled as a curated demonstration edit, not sales figures.

## Admin

![Administrator sign in](m004-catalogue/admin-login-1440.png)

![Admin dashboard](m004-catalogue/admin-dashboard-1440.png)

![Product list](m004-catalogue/admin-products-1440.png)

![Add product](m004-catalogue/admin-product-create-1440.png)

![Category list](m004-catalogue/admin-categories-1440.png)

Two-factor setup screenshots were not kept, because that page shows a QR code and recovery codes.

## Width results

Measured with Chrome. No horizontal overflow. No broken images after catalogue files were made readable by the web server group.

| Width | Overflow | Filter drawer | Notes |
| --- | --- | --- | --- |
| 320px | None | Opened | Pass |
| 375px | None | Opened | Pass |
| 390px | None | Opened | Pass |
| 768px | None | Opened | Pass |
| 1024px | None | Sidebar filters | Headless Chrome left a 1009px content width |
| 1440px | None | Sidebar filters | Pass |
| 1920px | None | Sidebar filters | Pass |

## Interactions checked

| Interaction | Result |
| --- | --- |
| Shop lists four sample gifts | Pass |
| Search for Midnight | Only The Midnight Keepsake |
| Chocolate category | Only The Blush Parcel, sold out |
| Sort by price, low to high | Blush, Quiet Evening, Rose Reverie, Midnight Keepsake |
| Sold-out filter | The Blush Parcel only |
| Price range ₹3,000 to ₹4,000 | The Midnight Keepsake, not The Blush Parcel |
| Product page | Sample marker, price, availability, photographs |
| Homepage featured products | Database cards with sample badges |
| Guest `/admin` | Redirected to sign in |
| Filter drawer | Opened at compact widths |
| Console errors | None in the Chrome report |
| Failed media responses after the storage permission fix | None |

## Performance

Chrome, local Apache, shop page:

| Measure | Result |
| --- | --- |
| DOM content loaded | 297 ms |
| Load | 323 ms |
| First contentful paint | 204 ms |
| Transfer | 508,343 bytes across 20 resources |
| Homepage load | 163 ms |
| Shop queries | 9 |
| Homepage queries | 12 |

## Limitations

- Placeholder photographs are not Thulika products.
- Sample products and prices stay marked.
- Checkout is not open. Add to bag remains a local preview.
- Windows browsers were not used.
- The admin interface is a functional catalogue tool, not the later full dashboard.
- A live browser submit of a new product after two-factor authentication was not completed in this review. Automated tests create products through the same form route, and a labelled demonstration product with an uploaded photograph was published at `/shop/demo-creation-hamper`.
