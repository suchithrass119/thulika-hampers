# M004.1: Functional Test Report

2 January 2027. Local Chrome verification against `http://thulika.localhost`. **M004.1 is not approved.**

A Bootstrap 5 migration was started in the working tree and then cancelled. Those uncommitted changes were restored from the M004.1 commit without a Git reset. Tailwind CSS remains the official frontend. After that reversal, and after the reusable administration Blade components were added, the catalogue workflows below were run again.

A disposable local administrator and disposable catalogue records were used. Authentication was not bypassed. After verification, the disposable records and administrator were removed. The five demonstration products and the existing local administrator were kept.

Two-factor authentication in the browser used a recovery code. Authenticator-app codes, QR codes and recovery codes are not recorded here.

## Browser workflows

| Step | Result |
| --- | --- |
| 1. Administrator login | PASSED |
| 2. Two-factor authentication | PASSED |
| 3. Dashboard access | PASSED |
| 4. Category creation | PASSED |
| 5. Subcategory creation | PASSED. The subcategory was saved under the disposable parent. |
| 6. Occasion creation | PASSED |
| 7. Collection creation | PASSED |
| 8. Product creation | PASSED |
| 9. Multiple image uploads | PASSED |
| 10. Product classification | PASSED |
| 11. Price updates | PASSED |
| 12. Discount updates | PASSED |
| 13. Stock adjustments | PASSED |
| 14. Featured product selection | PASSED |
| 15. Product publication | PASSED |
| 16. Public catalogue visibility | PASSED |
| 17. Dynamic homepage updates | PASSED |
| 18. Product editing | PASSED |
| 19. Product archiving | PASSED |
| 20. Public removal of archived products | PASSED. The archived product URL returned 404. |
| 21. Administrator logout | PASSED |
| 22. Protected pages after logout | PASSED. `/admin` and `/admin/products` returned to sign-in. |

The same create, publish, stock, archive and logout path was exercised by `scripts/verify-admin.mjs` after two-factor authentication.

## Automated tests

`composer check`: 130 passed, 2719 assertions.

Covered in PHPUnit:

- Shared administration layout and real catalogue counts
- Allowlisted sort and page size
- Occasion and collection create, then hide when inactive
- Occasion and collection edit, activate, deactivate, archive and product assignment
- Product restore to draft
- Stock adjustment history and negative rejection
- Concurrent stock adjustments keeping a consistent ledger
- Administration colour pairs meeting WCAG AA
- Customer refusal on catalogue modules
- Stored XSS, inactive occasion images, stock reason allowlist, guest stock refusal

## Customer-facing checks

| Check | Result |
| --- | --- |
| Design A homepage still loads | PASSED |
| Sample-data labels remain | PASSED |
| Published disposable product appeared in shop, homepage and search | PASSED |
| Archived disposable product left the shop | PASSED |
| Customer registration, checkout and payment | Remain closed. Not enabled. |

## Responsive checks

Chrome device metrics were used at 320, 375, 390, 768, 1024, 1440 and 1920 CSS pixels. `scrollWidth` matched `clientWidth` on dashboard and product pages at every width. Off-canvas sidebar elements can sit outside the viewport while closed; that did not create page-level horizontal scrolling.

| Width | Dashboard | Products | Mobile navigation |
| --- | --- | --- | --- |
| 320 | PASSED, no page overflow | PASSED | PASSED |
| 375 | PASSED | PASSED | PASSED |
| 390 | PASSED | PASSED | PASSED |
| 768 | PASSED | PASSED | PASSED |
| 1024 | PASSED | PASSED | Desktop sidebar |
| 1440 | PASSED | PASSED | Desktop sidebar |
| 1920 | PASSED | PASSED | Desktop sidebar |

## Performance

Measured on this Ubuntu host through the Laravel HTTP kernel, not through Apache. Query counts include the request work for that page.

Environment: PHP 8.2.37, Laravel 12.78.0, MySQL 8.4.13, local demonstration catalogue of 5 products.

| Page | Status | Queries | Kernel time |
| --- | --- | --- | --- |
| `/` | 200 | 14 | 83.6 ms |
| `/shop` | 200 | 9 | 40.3 ms |
| `/shop/midnight-keepsake` | 200 | 6 | 8.1 ms |
| `/admin` | 200 | 14 | 17.1 ms |
| `/admin/products` | 200 | 7 | 14.8 ms |
| `/admin/categories` | 200 | 3 | 19.4 ms |
| `/admin/occasions` | 200 | 2 | 12.7 ms |
| `/admin/collections` | 200 | 2 | 10.6 ms |
| `/admin/inventory` | 200 | 3 | 8.8 ms |

Chrome reported a dashboard navigation load of 53 ms after sign-in. These figures are local measurements only.

## Occasion and collection lifecycle

PHPUnit and Chrome both tested occasion and collection creation, editing, activation, deactivation, archiving and product assignment. Details are in `M004-1-APPROVAL-EVIDENCE.md`.

## Contrast and concurrent stock

Twenty-four administration text pairs met WCAG AA. The lowest measured pair was the warning badge at 5.16:1. axe-core reported no `color-contrast` violations on the reviewed administration pages. Concurrent stock adjustments kept a consistent ledger on the test database.

## Untested

- Windows browsers
- Screen-reader review
- Keyboard-only completion of every form
- Reduced-motion preference in a live browser
- Measured contrast of Design A text over photographs
- Live concurrent stock edits from two browser sessions
- Live browser upload of category, occasion and collection images
- Live restore of archived occasions and collections
- Production hosting
