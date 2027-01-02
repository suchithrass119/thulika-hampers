# M004.1: Security Report

2 January 2027. Gate against `.cursor/rules/security.mdc` and `SECURITY-CHECKLIST.md`.

**Result: no new Critical, High or Medium finding was introduced by M004.1.** SF-010, SF-011 and SF-012 remain open. Passing tests does not mean the application is secure. This is not a production-ready release.

On 2 January 2027 a cancelled Bootstrap migration was reversed without a Git reset. Tailwind CSS remains the official frontend. Administration pages were then moved onto reusable Blade components. The gate below was run again after that work. The attack surface did not grow.

## Attack surface added

| Surface | Protection |
| --- | --- |
| Occasion, collection and inventory administration | Administrator role, confirmed two-factor authentication, policies, Form Requests |
| Restore routes | POST only, CSRF, authorization |
| Image reorder | Allowlisted image identifiers belonging to the product |
| Stock adjustment | Authorized administrator, allowlisted reason, non-negative integer, row lock |
| Occasion and collection images | Same upload pipeline as M004; private storage; public only when the owner is public |
| Account settings and security pages | Signed-in administrator with two-factor authentication |
| Admin list filters | Allowlisted search, status, sort and page size |

Production still returns 404 for shop, media, login and administration.

## Checklist

| # | Review | Result |
| --- | --- | --- |
| 1 | New attack surface | Occasion, collection and inventory admin, restore, image order, account pages. Production remains closed. |
| 2 | Authentication and authorization | Fortify, two-factor authentication, policies for products, categories, occasions, collections and inventory. Guests and customers are refused. |
| 3 | Input validation | Form Requests. Sort, filters, page size, stock reason and image order are allowlisted. |
| 4 | Database queries | Eloquent and the query builder with bindings. Search wildcards escaped. No raw SQL. |
| 5 | Output escaping | Escaped Blade. Stored occasion names with script tags were escaped in tests. |
| 6 | Dependencies | No new packages remain. Bootstrap was never committed. Composer audit: no advisories. npm audit: 0 vulnerabilities. Tailwind CSS 4 remains installed. |
| 7 | Regression tests | `composer check`: 104 passed, 2632 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or in `app`, `bootstrap`, `config`, `database`, `docs`, `resources`, `routes`, `scripts` and `tests`. Semgrep 1.190.0: 0 findings. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS and a production PHP version were not tested. |

## Requested tests

| Test | Result |
| --- | --- |
| SQL injection | Passed for allowlisted filters. Hostile sort and page size values are rejected. |
| Stored XSS | Passed. Script tags in occasion names were escaped. |
| Reflected XSS | Passed. Hostile product search terms were escaped. |
| DOM XSS | Passed. Administration JavaScript does not write HTML strings into the page. Source safety tests still forbid `innerHTML`. |
| CSRF | Passed. State-changing routes use the `web` middleware. HTTP tests assert the middleware. |
| Broken access control | Passed. Guests are redirected. Customers receive 403 on catalogue modules. |
| IDOR | Passed by existing image-delete tests. Occasion and collection images follow the same ownership checks. |
| Privilege escalation | Passed. Registration is absent. Occasion forms cannot change role. |
| Mass assignment | Passed. Role, price and stock remain guarded. |
| Unauthorized administrator access | Passed. Catalogue pages require sign-in, an administrator role and two-factor authentication. |
| Two-factor bypass | Passed. An administrator without two-factor authentication cannot open products. |
| Session fixation | Session regeneration at sign-in remains Fortify's default. Not retested as a separate live attack. |
| Session hijacking risks | Cookie flags from earlier milestones remain. Live theft testing was not done. |
| Brute-force login | Existing login throttle tests still pass. |
| Malicious image uploads | Existing SVG, PHP and disguised JPEG tests still pass. Occasion image upload uses the same service. |
| Directory traversal | Media identifiers must match the catalogue ULID pattern. |
| Unsafe image processing | MIME, dimension and decoded-size limits remain. GD re-encodes uploads. |
| Price manipulation | Prices come from validated server input and are stored as paise. |
| Negative inventory | Passed. Negative stock is rejected. |
| Concurrent stock adjustments | `lockForUpdate` is used. A live concurrent browser race was not run. |
| Unauthorized stock modification | Passed. Guests cannot adjust stock. |
| Draft and archived product exposure | Passed. Archived products return 404 on the shop. |
| Sensitive information leakage | Login errors remain generic. Production closes administration. |
| Unsafe redirects | Administration redirects use named routes. |
| CSP | Live login headers still omit `unsafe-inline` and `unsafe-eval`. |
| Dependency vulnerabilities | Composer and npm audits were clean. |
| Secret leakage | Gitleaks found no leaks in Git history or application source. `.env` remains ignored. |

## Automated results

| Check | Result |
| --- | --- |
| `composer check` | Pass. Pint, Larastan level 8, 130 tests, 2719 assertions |
| `composer security` | Pass. Composer audit clean, npm audit clean, 35 security tests, 187 assertions |
| Gitleaks 8.30.1 | No leaks in Git history or application source directories |
| Semgrep 1.190.0 | 356 rules on 315 tracked files: 0 findings. Changed administration views and the new Blade components: 0 findings. |
| Live headers | CSP remains without `unsafe-inline` or `unsafe-eval` |

## Tests added

`tests/Feature/AdminCatalogueTest.php`, `tests/Feature/AdminContrastTest.php`, `tests/Feature/ConcurrentStockTest.php` and `tests/Feature/Security/AdminCatalogueSecurityTest.php`.

## Not tested

- OWASP ZAP
- Windows browsers, XAMPP, Laragon and WSL2
- A production PHP version
- Screen-reader review
- Measured contrast of Design A text over photographs
- Live concurrent stock adjustments from two browsers. A local two-process ledger test passed.
- HTTPS
- Manual penetration testing beyond the checks above
