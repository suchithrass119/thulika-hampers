# Thulika Hampers: Architecture

Status: **approved with corrections on 29 December 2026** (revision 2). See `PROGRESS.md` for what is actually built.

## 1. Platform

| Item | Decision |
| --- | --- |
| Framework | Laravel 12 |
| PHP | 8.2 compatible. Composer resolves against 8.2.37, and platform checks are never bypassed. |
| Database | MySQL 8 |
| Frontend | Blade, Tailwind CSS 4, Alpine.js (CSP build), GSAP, Vite 7 |
| System software | Only what is already installed. No system changes by the project or its scripts. |

### Required before public launch

These are launch blockers, tracked in M012:

- **PHP:** security support for 8.2 ends on 31 December 2026. Production must run a supported version.
- **Laravel:** security fixes for 12 end on 24 February 2027. Laravel 13 needs PHP 8.3 or later, so the PHP upgrade comes first.

To keep that upgrade small, the code avoids deprecated framework features and unmaintained packages.

## 2. Shape

A modular monolith: one Laravel application, one database, server-rendered Blade. Modules are plain namespaces, with no module package.

```
app/
  Modules/
    Catalog/      products, variants, categories, collections, search
    Inventory/    stock changes and the stock ledger
    Hamper/       Build Your Own Hamper rules, bespoke requests
    Cart/         cart, gift options, cart merging, wishlist
    Checkout/     pricing, coupons, delivery, availability, order placement
    Orders/       order lifecycle, tracking, payments
    Customers/    accounts, addresses, roles
    Content/      homepage sections, banners, reviews, settings, enquiries
    Reporting/    read-only report queries
  Support/        shared code with no business rules of its own
resources/views/
  components/     ui, layout, storefront, admin
  storefront/     pages
  admin/          pages
```

Each module holds what it needs from `Models`, `Enums`, `Services`, `Policies`, `Http/Controllers`, `Http/Requests` and `routes.php`. A `routes.php` file in a module is loaded automatically. Module folders are created when a milestone needs them, not before.

Rules:

- Controllers validate through a Form Request, call one service or query, and return a view or redirect.
- Service classes exist where there is a business rule or a transaction. Simple admin CRUD uses Eloquent directly.
- Modules call each other's services. They do not write to each other's tables.

## 3. Services that carry the business rules

Each rule has one owner, so it is never written twice.

| Service | Responsibility |
| --- | --- |
| `PriceCalculator` | The only place totals are computed, including wrapping, ribbon and add-ons |
| `CouponService` | Eligibility, discount amount, redemption limits |
| `StoreAvailability` | Whether orders are accepted now: master switch, closures, message to show |
| `DeliveryPlanner` | Zone and fee for a pincode, bookable dates and slots |
| `HamperBuilder` | Box capacity, allowed items, minimum fill |
| `InventoryService` | The only writer of stock. Every change adds a ledger row. |
| `PlaceOrder` | The checkout transaction |
| `OrderStateMachine` | Allowed status transitions and their side effects |
| `ImageService` | Validates, re-encodes and resizes uploads |

### Delivery dates

`DeliveryPlanner` works out the earliest date as: today (or tomorrow after the order cut-off) + the longest preparation time in the cart + the zone's transit days. It then skips non-delivery weekdays, closures and full slots.

### Checkout transaction

`PlaceOrder` runs in one database transaction:

1. Return the existing order if this idempotency key was already used.
2. Check that the store is accepting orders.
3. Lock the variants with `SELECT ... FOR UPDATE`, in ascending id order to avoid deadlocks.
4. Lock the delivery slot and the coupon, if used, and recheck their limits.
5. Recalculate every price on the server. Prices from the browser are never trusted.
6. Fail with a clear message if stock is short or the slot is full.
7. Write the order, items, address, payment and coupon redemption.
8. Decrement stock and write ledger rows.
9. Empty the cart.

Emails are queued after commit. Cancelling an order restores stock through the same service.

### Payments

Version 1 is planned around methods with no gateway fee: cash on delivery, and UPI or bank transfer. A transfer is marked paid only by an authorized person who has checked the actual bank record and entered its reference; a customer's screenshot or claim never counts. Every confirmation is written to the audit log. Each sits behind a `PaymentMethod` interface so a gateway can be added later. To be confirmed before M009.

### Abandoned carts

A cart counts as abandoned when it has items and no activity for a configurable period. This is a query on the cart, not a stored status. The admin sees a list with contact details where known. No automatic messages are sent, because those need customer consent.

## 4. Content the owner manages without code

| Content | Where it lives |
| --- | --- |
| Homepage order, visibility and schedule | `homepage_sections` |
| Hero slides and promotional banners | `banners` |
| Products, categories, occasions, seasonal collections | Catalogue tables |
| Announcement bar and promotional text | `settings` |
| Contact details, WhatsApp number, social links | `settings` |
| Store closure, order cut-off, delivery days | `store_closures`, `settings` |

Homepage sections come from a fixed set of designed types: hero, story, collection feature, occasion index, product edit, hamper builder invitation, testimonial, promo strip. The owner chooses, orders, schedules and writes them. Layout stays in code, so the design cannot be broken from the admin.

## 5. Catalogue data

M004 stores the catalogue in MySQL and still uses the view objects from the earlier design.

- Pages receive small read-only view objects, such as `ProductCard`, never raw arrays or models.
- `DatabaseHomepageSource` supplies homepage content from published catalogue rows.
- Sample seed data stays marked. Production refuses the demo seeder and closes the shop.
- The mock homepage source remains only so a production test can prove sample mock data is refused.

## 6. Security

The standard is OWASP ASVS Level 2. The permanent rule is `.cursor/rules/security.mdc`; controls and their state are in `SECURITY.md`, threats in `THREAT-MODEL.md`. The table below is the design, not a list of finished work.

Two gates are mandatory: every milestone ends with the security gate in `SECURITY-CHECKLIST.md`, and public deployment needs the full release gate. Open Critical or High findings block both.

| Concern | Approach |
| --- | --- |
| Authentication | Laravel Fortify with our own Blade screens. Login throttling, email verification, password reset. Two-factor required for admin roles. |
| Authorization | `role` enum on users: customer, staff, manager, owner. Gates and policies on every admin route. |
| CSRF | Laravel middleware on all state-changing routes. GET never changes data. |
| Request baseline | Trusted host check, security headers, closed CORS, hardened session cookies. Built in M001. |
| XSS | Escaped Blade output. Unescaped output is not used for user or admin content. No rich text: managed content is plain text. Links accept only safe URL schemes. A Content Security Policy without inline code, which is why the CSP build of Alpine is used and templates contain no inline scripts or styles. |
| Uploads | Type, size and pixel dimensions checked before decoding, images decoded and re-encoded, random filenames, metadata stripped. SVG refused. Video limited to MP4 and WebM, by managers and owners only. |
| Customer data | Always loaded through its owner, never by id alone |
| Guest orders | Tracking needs order number plus matching email or phone, and is rate limited. Email links are signed. |
| Secrets | `.env` only, readable only by its owner. The owner account is created by an interactive command, not a seeded password. |
| Audit | Admin changes to orders, prices, stock, coupons and settings are logged |

### Development folder inside Apache's web root

The project may sit in a folder Apache already serves. The dedicated local site is `http://thulika.localhost`, with DocumentRoot set to `public/` only, and access limited to this computer. Until that site is enabled, keep the project folder private. `php artisan serve` remains available for troubleshooting. In production, the web server must point at `public/` only.

## 7. Frontend

The storefront should read as a luxury editorial publication that happens to sell gifts.

### Design system

Design A, Timeless Luxury, is the approved visual direction and the official foundation for later customer-facing modules. The approved homepage must not change without the owner's permission. Designs B–F remain as local previews.

- `resources/css/tokens.css` names every token. `themes/*.css` gives each direction its values under `[data-direction]`. Components use token names only, never a colour value.
- Component styles are in `resources/css/components`, Blade components in `resources/views/components/ui`.
- Layout and fluid type follow the width of the surrounding `.stage`, not the screen, so a component behaves the same in a page, a panel or a preview.
- Decorative golds, roses and sages are never used for text. A test checks the contrast of every text pairing.
- States can be displayed with `data-state="hover"`, `focus` or `active`, which only the showcase uses.
- The showcase is the `DesignSystem` module. It is not registered outside `local` and `testing`, and a middleware refuses it there even if a route cache is copied over.
- M002.1 added concepts D, E and F. `Concept` lists all six; `Direction` still holds only A, B and C. Each new concept has its own view and stylesheet in `dev/concepts` and `css/concepts`, so it loads only its own fonts. See `M002-1-DESIGN-EXPLORATION.md`.
- `public/brand` holds the logo concepts, built by `scripts/brand/build-logos.py`. That script needs Python with `fonttools` and `brotli`; the site does not.

### Signature moments

| Moment | Behaviour | Milestone |
| --- | --- | --- |
| Ribbon | One thin ribbon draws itself with scroll and links the homepage sections. It returns in the hamper builder and order confirmation. | M002, M003 |
| Hero | Full-width, cinematic, slow image movement and staged type | M003 |
| Image reveal | Images uncover from behind an ivory panel, once each | M002 |
| Product hover | Second image crossfade, slow zoom, detail line slides in. On touch screens the details are simply visible. | M002, M004 |
| Occasions | Large typographic index whose image changes with the focused occasion | M003 |
| Shopping bag | Drawer with contents, gift options and delivery hint. Mock in M003, live in M008. | M003, M008 |
| Gift box opening | A lid lifts once, on the hamper builder introduction and order confirmation only | M007, M009 |
| Hamper preview | Box, items, wrapping and ribbon colour update as the customer chooses | M007 |

### Motion rules

- Only transform, opacity and clip-path are animated. One focal animation at a time.
- GSAP is loaded only on pages that use it.
- Content is complete and visible without JavaScript.
- `prefers-reduced-motion` replaces movement with an immediate final state.

### Mobile

Designed separately, not shrunk: portrait hero crops, thumb-reachable bag and filter controls, swipeable galleries, sticky purchase bar, targets of at least 44px, no feature that depends on hover.

### Placeholder images

Public-domain (CC0) photographs in `resources/images/storefront`, listed in `IMAGE-CREDITS.md`. They do not show our products. Saving a new JPEG under the same name and running `composer images` replaces it on the site.

### Blade components

| Group | Components |
| --- | --- |
| `ui` | button, link, input, select, textarea, checkbox, field-error, badge, modal, drawer, accordion, breadcrumb, pagination, price, rating, icon, picture, video, toast |
| `layout` | storefront, admin, account, announcement-bar, header, mega-menu, mobile-nav, footer, seo |
| `storefront` | hero, ribbon, reveal, editorial-split, story, occasion-index, collection-feature, product-tile, editorial-tile, product-gallery, variant-picker, personalization-form, gift-options, bag-drawer, filter-panel, delivery-picker, order-summary, order-timeline, review, whatsapp-link |
| `hamper` | box-picker, item-picker, ribbon-picker, capacity-meter, hamper-preview, gift-box |
| `admin` | sidebar, topbar, breadcrumbs, titlebar, button, card, stat, filters, filter, table, toolbar, pagination, confirm, badge, alert, empty, footer. Later modules may add form-section, media-uploader, section-editor and a plain-SVG bar-chart |

### SEO, accessibility, performance

- Per-page title, description, canonical and Open Graph tags; Product, Breadcrumb and Organization structured data; sitemap and robots file.
- Target WCAG 2.2 AA: keyboard operation, visible focus, labelled fields, managed focus in drawers and modals.
- AVIF and WebP with JPEG fallback in several widths, fixed dimensions, lazy loading below the fold. Video never autoplays with sound.

## 8. Testing

PHPUnit. Foundation and mock-data tests need no database. From M005, tests run on MySQL, because row locking and full-text search behave differently on SQLite.

Priority areas: price calculation, coupon limits, delivery dates, slot capacity, stock under concurrent checkout, checkout idempotency, cart merging, order transitions, role access to each admin route, upload rejection.

## 9. Deliberately left out

| Not used | Why |
| --- | --- |
| Redis | Database cache and queue are enough at this scale |
| Livewire, Filament, React | Outside the requested stack |
| Laravel Sail, Pail, Axios, Concurrently | Come with the Laravel skeleton but are not needed |
| Roles package | Four fixed roles fit in an enum |
| Chart library, search server | Simple SVG bars and MySQL full-text search are enough |
| Page-builder package | Fixed section types protect the design |
