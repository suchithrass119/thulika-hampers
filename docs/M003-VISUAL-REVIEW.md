# M003: Visual Review

2 January 2027. **The owner visually approved the Design A homepage. M003 is APPROVED FOR LOCAL DEVELOPMENT.**

Design A remains the official visual foundation. The approved homepage must not change without the owner's permission. Outstanding visual limitations remain: placeholder images, including `occasion-baby` at 441px, and sample product data. Windows browsers were not used.

Built-in IDE screenshots timed out, so verification used the installed Google Chrome in headless mode through `scripts/verify-homepage.mjs`. The approved Design A homepage was not redesigned.

## Before and after

Design A preview, before M003:

![Design A preview at 1440px](m003-homepage/before-design-a-1440-viewport.png)

Official homepage, after M003:

![Official homepage at 1440px](m003-homepage/home-1440-viewport.png)

The hero, palette, type, Brush logo, navigation and product cards stay with Design A. The official page adds a sample-data bar and the extra M003 sections. Invented preview testimonials were removed.

## Desktop

![1440px full page](m003-homepage/home-1440-full.png)

![1920px hero](m003-homepage/home-1920-viewport.png)

![1440px product cards](m003-homepage/home-1440-products.png)

![1440px footer](m003-homepage/home-1440-footer.png)

## Tablet

![768px hero](m003-homepage/home-768-viewport.png)

![768px full page](m003-homepage/home-768-full.png)

![1024px hero](m003-homepage/home-1024-viewport.png)

![1024px products](m003-homepage/home-1024-products.png)

## Mobile

![320px hero](m003-homepage/home-320-viewport.png)

![375px hero](m003-homepage/home-375-viewport.png)

![390px hero](m003-homepage/home-390-viewport.png)

![375px full page](m003-homepage/home-375-full.png)

![320px products](m003-homepage/home-320-products.png)

![375px footer](m003-homepage/home-375-footer.png)

![375px menu](m003-homepage/mobile-nav-375.png)

## Width results

Measured with Chrome. No horizontal overflow. No image that finished loading was broken. The footer was present at every width.

| Width | Overflow | Navigation | Notes |
| --- | --- | --- | --- |
| 320px | None | Menu opened | Occasion cards stack to one column, matching the existing Design A rule |
| 375px | None | Menu opened | Pass |
| 390px | None | Menu opened | Pass |
| 768px | None | Menu opened | Pass |
| 1024px | None | Menu opened | Headless Chrome left a 1009px content width after the scrollbar, so the Design A container query kept the compact header. The menu worked. |
| 1440px | None | Desktop links, no wrap | Pass |
| 1920px | None | Desktop links, no wrap | Pass |

A small homepage rule keeps desktop navigation labels on one line. That does not change the Design A preview stylesheet.

## Interactions checked

| Interaction | Result |
| --- | --- |
| Add sample product to bag | Bag opened with The Midnight Keepsake, quantity 1, ₹3,450 |
| Sold-out control | The Blush Parcel remained sold out |
| Personalisation field | Note changed to “For Meera, with love” |
| Enquiry button | Toast: nothing was sent |
| Search dialog | Opened |
| Mobile menu | Opened at compact widths |
| In-page anchors | No missing targets after product ids were added |
| Console errors | None |
| Failed network responses | None |
| Sample marker | Visible |

## Limitations

- Placeholder photographs are not Thulika products. `occasion-baby` is only 441px wide, so that card is softer than the others on large screens.
- Featured and bestsellers currently use the same four sample products, in different order.
- The shared bag drawer still contains the Design A checkout preview text. Checkout is not available.
- Search is a later milestone.
- Collection sections share one feature layout, reversed on alternate rows.
- Windows browsers were not used for this review.
- Full-page captures are long because the homepage now includes every requested section.

Further screenshots and the raw measurement file are in `docs/m003-homepage/`.
