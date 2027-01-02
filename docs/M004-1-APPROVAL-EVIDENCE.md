# M004.1: Approval evidence

2 January 2027. Ready for the owner's visual and functional review. **M004.1 is not approved.** M005 has not started.

This pack records the evidence requested for final M004.1 review. It does not mark the milestone complete.

Local addresses:

- Administration: [http://thulika.localhost/admin](http://thulika.localhost/admin)
- Administrator sign in: [http://thulika.localhost/login](http://thulika.localhost/login)
- Customer homepage: [http://thulika.localhost/](http://thulika.localhost/)
- Customer shop: [http://thulika.localhost/shop](http://thulika.localhost/shop)

Tailwind CSS 4 remains the official frontend. The cancelled Bootstrap migration was not restarted. InfinityFree was not modified. Design A was not redesigned.

## Requested screenshots

Taken in Google Chrome on `http://thulika.localhost` after two-factor authentication. The sidebar shows the disposable approval administrator. That account and the disposable occasion and collection were removed afterwards. No QR codes, recovery codes or passwords are shown.

| Requested view | File |
| --- | --- |
| Admin dashboard | `docs/m004-1-admin/admin-dashboard-1440.png` |
| Product management | `docs/m004-1-admin/admin-products-1440.png` |
| Add product form | `docs/m004-1-admin/admin-product-create-1440.png` |
| Edit product form | `docs/m004-1-admin/admin-product-edit-1440.png` |
| Category management | `docs/m004-1-admin/admin-categories-1440.png` |
| Occasion management | `docs/m004-1-admin/admin-occasions-1440.png` |
| Collection management | `docs/m004-1-admin/admin-collections-1440.png` |
| Inventory management | `docs/m004-1-admin/admin-inventory-1440.png` |
| Stock movement history | `docs/m004-1-admin/admin-inventory-history-1440.png` |
| Collapsed sidebar | `docs/m004-1-admin/admin-sidebar-collapsed-1440.png` |
| Mobile dashboard | `docs/m004-1-admin/admin-dashboard-375.png` |
| Mobile product management | `docs/m004-1-admin/admin-products-375.png` |
| Customer homepage | `docs/m004-1-admin/customer-home-1440.png` |
| Customer shop | `docs/m004-1-admin/customer-shop-1440.png` |

## Approved reference comparison

The approved reference is `docs/m004-1-admin/approved-admin-reference.png`. The implemented product page is `docs/m004-1-admin/admin-products-1440.png`.

Matching structure:

- Deep burgundy full-height sidebar with the Thulika Hampers wordmark
- Wine top bar titled **Thulika Hampers — Administration**
- Warm ivory content area
- Burgundy rounded title bar, **PRODUCT MANAGEMENT**
- Labelled filters, add button, blush and white rows
- Status text and row actions
- Footer with a dynamically generated year

Intentional differences from the drawing:

- The live catalogue uses the real demonstration products, not the three sample rows in the reference
- Extra filters were added for occasion, collection, sort and page size
- Orders, Customers and Reports stay hidden until those modules exist
- The profile control is a letter avatar, not a photograph
- Prices are the demonstration catalogue prices, stored as integer paise

The implemented panel follows the approved burgundy direction. It is not a generic admin template.

## Occasion and collection confirmation

These workflows were tested in PHPUnit and again in Chrome after two-factor authentication.

| Workflow | Occasion | Collection |
| --- | --- | --- |
| Creation | PASSED | PASSED |
| Editing | PASSED | PASSED |
| Activation | PASSED | PASSED |
| Deactivation | PASSED | PASSED |
| Archiving | PASSED | PASSED |
| Product assignment | PASSED | PASSED |

Inactive or archived occasions left the homepage and shop navigation. Inactive or archived collections no longer filtered the shop to the assigned product. The homepage shows only the first five public collections other than bestsellers, so a newly created collection is verified on the shop collection filter rather than by assuming it will appear on the homepage.

## Measured colour contrast

Tools: the project's WCAG contrast helper and axe-core 4.14.1 in local Chrome. No paid service was used.

Twenty-four administration token pairs all met WCAG AA 4.5:1. The lowest measured pair was the warning badge at 5.16:1. Muted text on blush rows measured 5.43:1. Champagne on the sidebar measured 6.35:1.

Live axe-core `color-contrast` results:

| Page | Violations | Passes | Incomplete |
| --- | --- | --- | --- |
| Admin dashboard, products, forms, categories, occasions, collections, inventory, stock history, mobile dashboard, mobile products | 0 | 49 to 116 nodes per page | 0 |
| Customer homepage | 0 | 79 | 27 |
| Customer shop | 0 | 93 | 5 |

axe-core could not finish measuring some Design A text over photographs. Those homepage and shop nodes remain incomplete, not failed. Details are in `docs/m004-1-admin/approval-report.json`.

## Concurrent stock adjustment

`scripts/test-concurrent-stock.php` ran two processes against `thulika_test` only. Both called `InventoryService::setStock` on the same variant. The row lock kept a consistent ledger.

Example result from this review: final stock 6, two movements, balances 4 then 6, changes -6 then +2. `tests/Feature/ConcurrentStockTest.php` repeats that check.

This is a local process test. Two live browser sessions adjusting stock at the same moment were not run.

## Acceptance checklist

Status values: PASSED, FAILED, UNTESTED, BLOCKED.

### Non-negotiable requirements

| Requirement | Status |
| --- | --- |
| Maximum application security and `security.mdc` | PASSED for this local gate. Passing tests does not mean the application is secure. |
| Zero additional development cost | PASSED |
| Laravel and MySQL preserved | PASSED |
| Ubuntu and Windows portability kept | PASSED for existing setup files. Windows runtime was not retested in this review. |
| Existing records preserved; no destructive migration | PASSED |
| Design A appearance unchanged | PASSED |
| InfinityFree unchanged | PASSED |
| Local application not exposed publicly | PASSED |
| M005 not started | PASSED |

### Administration design and layout

| Requirement | Status |
| --- | --- |
| Matches the approved burgundy reference | PASSED, with the differences listed above |
| Burgundy, wine, ivory, champagne, blush palette | PASSED |
| No purple, forest green or olive theme | PASSED |
| Accessible semantic colours | PASSED |
| Shared admin layout, sidebar, top bar, breadcrumbs, title bars, cards, footer | PASSED |
| Collapsible desktop sidebar and mobile drawer | PASSED |
| Menu search, grouped navigation, keyboard reachability of the chrome | PASSED for the controls that were exercised. Keyboard-only completion of every form remains UNTESTED. |
| No fake notifications or unused header controls | PASSED |
| Future modules hidden, no broken links | PASSED |
| Dashboard uses real catalogue counts and no invented sales figures | PASSED |
| Demonstration data labelled | PASSED |

### Catalogue management

| Requirement | Status |
| --- | --- |
| Product add, view, edit, archive, restore, search, filters, sort, pagination | PASSED |
| Product form sections, rupee display, integer paise, image upload and order | PASSED |
| Category and subcategory management, circular parent refusal, archive protection | PASSED |
| Occasion create, edit, activate, deactivate, archive, assign products | PASSED |
| Collection create, edit, activate, deactivate, archive, assign products | PASSED |
| Collections labelled curated, no invented bestseller statistics | PASSED |
| Inventory list, low-stock and sold-out badges, history, authorized adjustment | PASSED |
| Negative stock refused; transactions and `lockForUpdate` | PASSED |
| Concurrent stock ledger consistency | PASSED in the local process test |

### Browser, customer integration, responsive checks

| Requirement | Status |
| --- | --- |
| Login, two-factor authentication, catalogue workflows, logout, protection after logout | PASSED in earlier M004.1 browser verification and again where this review re-ran catalogue checks |
| Administrator changes update the public catalogue | PASSED |
| Draft, inactive and archived records stay private | PASSED |
| Registration, checkout and payment remain closed | PASSED |
| Widths 320 to 1920 without page-level overflow | PASSED in earlier M004.1 verification. This review recaptured 375px dashboard and products. |
| Mobile product table | PASSED with controlled horizontal scrolling. Status and Action sit off-screen until the table is scrolled. |
| Colour contrast | PASSED for measured administration text and axe-core completed checks. Photograph overlays remain incomplete. |

### Security, documentation, GitHub

| Requirement | Status |
| --- | --- |
| Mandatory security tests listed in the original prompt | PASSED where automated tests exist. See remaining untested items. |
| `composer check` | PASSED. 130 tests, 2719 assertions. |
| `composer security` | PASSED. 35 tests, 187 assertions. Composer and npm audits clean. |
| Documentation listed in the original prompt | PASSED |
| Verified changes pushed to GitHub | PASSED. Commit `12ba608` is on `origin/main`. |
| M004.1 marked approved | Not done. Waiting for the owner. |

## Remaining untested requirements

- Windows browsers, XAMPP, Laragon and WSL2
- Screen-reader review
- Keyboard-only completion of every administration form
- Reduced-motion preference in a live browser
- Measured contrast of Design A text over photographs
- Two live browser sessions adjusting the same stock at once
- OWASP ZAP
- HTTPS and a production PHP version
- Manual penetration testing beyond the automated and browser checks already recorded
- A full visual pass of every tablet screenshot in this approval sitting; earlier M004.1 captures remain in `docs/m004-1-admin/`
- Live browser upload of category, occasion and collection images. Product image upload was tested. Inactive occasion images are covered by automated tests.
- Live restore of archived occasions and collections. Product restore to draft is covered by PHPUnit.
- Live visual confirmation of submit loading states and empty-result tables. The empty-state component is present on list pages.

## Security gate after this evidence

`composer check`: 130 passed, 2719 assertions.  
`composer security`: 35 passed, 187 assertions.  
SF-010, SF-011 and SF-012 remain open. SF-010 still blocks a public shop.

Do not treat this document as approval.
