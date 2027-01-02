# M004: Security Report

2 January 2027. Gate against `.cursor/rules/security.mdc` and `SECURITY-CHECKLIST.md`.

**Result: no new Critical or High finding was introduced by M004.** SF-010 remains a release blocker for a public shop. PHP 8.2 stays local-development only. Passing tests does not mean the application is secure.

## Attack surface

| Surface | Notes |
| --- | --- |
| `GET /shop`, `GET /shop/{slug}` | Local and testing only. Only active products. |
| `GET /media/{ulid}/{size}` | Serves re-encoded JPEGs from private storage. Draft product images return 404 to the public. |
| `GET/POST /login` and Fortify password routes | Local and testing only. Registration is absent. |
| `/admin/*` | Authenticated administrators with confirmed two-factor authentication. |
| `POST` catalogue forms | CSRF, authorization and server validation. |
| Image uploads | Content, MIME, size and dimension checks, then GD re-encode. |
| `php artisan thulika:create-admin` | Local and testing only. No default password. |
| Demo seeder | Local and testing only. Production throws. |

## Checklist

| # | Review | Result |
| --- | --- | --- |
| 1 | New attack surface | Shop, media, login, two-factor, admin catalogue, uploads, seeder and admin command. Production closes shop, media, login and admin. |
| 2 | Authentication and authorization | Fortify sign-in, login throttling, administrator role, two-factor before catalogue pages, product and category policies. Guests and customers are refused. |
| 3 | Input validation | Form Requests on shop filters and admin forms. Sort, availability and status are allowlisted. |
| 4 | Database queries | Eloquent and the query builder with bindings. Search `LIKE` values are escaped. No raw SQL. |
| 5 | Output escaping | Blade `{{ }}` only. Hostile search terms and stored product names are escaped in tests. |
| 6 | Dependencies | Laravel Fortify 1.45. Composer audit: no advisories. npm audit: 0 vulnerabilities. |
| 7 | Regression tests | `composer check`: 93 passed, 2568 assertions. `composer security`: 30 passed, 173 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or in project source, tests, resources, docs and scripts. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010, SF-011 and SF-012 remain. The public shop is still blocked. |

## Requested tests

| Test | Result |
| --- | --- |
| SQL injection | Passed. Hostile search strings returned 200. Invalid sort values were rejected. |
| Stored and reflected XSS | Passed. Script tags in search and product names were escaped. |
| CSRF | Passed. State-changing admin routes use the `web` middleware. Laravel skips CSRF in HTTP tests, so the test asserts middleware rather than a live 419. |
| Broken access control | Passed. Guests are redirected. Customers receive 403. Administrators without two-factor cannot open products. |
| IDOR | Passed. An image cannot be deleted through another product's URL. Customer order ownership is not in this milestone. |
| Unauthorized admin access | Passed. `/admin` requires sign-in, an administrator role and two-factor authentication. |
| Mass assignment | Passed. Role, price and stock are not fillable. Extra `role` and `price_paise` fields on product create were ignored. |
| Privilege escalation | Passed. Registration is 404. A customer cannot create products or become an owner. |
| Malicious file uploads | Passed. SVG, PHP and a PHP file named `.jpg` were rejected. JPEG uploads were re-encoded. |
| Directory traversal | Passed. Media paths must match the catalogue ULID pattern. |
| Unsafe image processing | Passed. MIME, `getimagesize`, pixel limits and decoded-size limits are enforced. GD re-encodes to JPEG. |
| Price manipulation | Passed. Prices come from validated server input and are stored as paise. |
| Negative inventory | Passed. Negative stock is rejected. |
| Draft product exposure | Passed. Draft and archived products are absent from the shop and return 404. Their images are not public. |
| Sensitive data leakage | Passed. Login errors do not reveal accounts. Production closes shop and admin. |
| Session vulnerabilities | Passed for cookie flags already in place. Fortify regenerates the session at sign-in. Logout invalidation follows Fortify defaults. |
| Dependency vulnerabilities | Passed. Composer and npm audits were clean. |

## Automated results

| Check | Result |
| --- | --- |
| `composer check` | Pass. Pint, Larastan level 8, 93 tests, 2568 assertions |
| `composer security` | Pass. Composer audit clean, npm audit clean, 30 security tests, 173 assertions |
| Gitleaks 8.30.1 | No leaks in Git history or project source |
| Semgrep 1.190.0 | 382 rules on 335 tracked files: 0 findings. A second scan of 106 untracked M004 files: 0 findings. |
| Live shop headers | CSP remains without `unsafe-inline` or `unsafe-eval` |

## Tests added

`tests/Feature/CatalogueTest.php`, `tests/Feature/CatalogueEmptyTest.php` and `tests/Feature/Security/CatalogueSecurityTest.php`.

## Not tested

- OWASP ZAP
- Windows browsers, XAMPP, Laragon and WSL2
- A production PHP version
- Screen-reader review
- A live browser submit of the admin product form after two-factor authentication. The form was opened after two-factor authentication, and the same save path is covered by automated tests.
- Manual penetration testing beyond the checks above
- HTTPS
