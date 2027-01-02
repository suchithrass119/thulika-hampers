# Security Test Plan

## Limits

- Active testing only on our own local or staging site. Never on production, and never on other systems on the same machine or network.
- Dedicated database `thulika_test` and user `thulika_test`, fictitious people only.
- No destructive commands against real data.

## Automated tests

Location: `tests/Feature/Security`. Run with `composer security`.

| Tests | State |
| --- | --- |
| Security headers on normal and error pages; HSTS rules | Exists |
| Trusted host pattern | Exists |
| CORS closed; session cookie settings | Exists |
| State-changing routes use CSRF-protected middleware | Exists |
| MySQL root refused | Exists |
| Tests use `thulika_test` and refuse the development database or user | Exists |
| Risky constructs in source | Exists |
| SVG files hold nothing active | Exists |
| Design pages absent in production; hostile input refused; no inline code (`tests/Feature/DesignSystem`) | Exists |
| Portable setup files, Apache templates, no machine paths in source | Exists |
| Static demonstration export script exists; `/deploy` is ignored by Git | Exists |
| Exported package scanned for PHP, secrets, localhost addresses and InfinityFree file-size limits | Run by `php scripts/export-static-demo.php` and `php scripts/scan-static-demo.php` |
| InfinityFree deploy scripts exist and do not store FTP passwords | Exists |
| Apache refuses `.env`, Git files, logs and setup scripts on `thulika.localhost` | Verified on this Ubuntu host after the virtual host was enabled |

### To be added with each feature

| Milestone | Tests |
| --- | --- |
| M003 | Homepage sample marker; mock data refused in production; hostile query strings ignored; no inline code (`tests/Feature/HomepageTest.php`) |
| M004 | Escaping of search terms and filters; unknown sort and filter values refused |
| M005 | Injection in login and registration; throttling; same response for known and unknown emails; session regeneration and invalidation; reset token reuse; each role against each admin route; role and status not mass assignable; admin without two-factor refused |
| M006 | Injection in search, filters, sorting and admin forms; stored scripts in products and settings; unsafe link schemes; uploads: script renamed as image, mixed file types, SVG, oversized dimensions, broken file, path in filename |
| M007 | Capacity and price tampering; hidden or inactive items |
| M008 | Negative, zero, huge and decimal quantities; another person's cart and wishlist |
| M009 | Changed totals; coupon limits and stock under concurrency; repeated submission; another customer's order; guest tracking guesses; forbidden status changes; payment confirmation by the wrong role; header injection in emails |
| M010 | Review by a non-buyer; stored scripts in reviews and enquiries; spam limits; audit entries |
| M011 | Formula injection in exports; report access by role |
| M012 | Full regression and staging scan |

Payloads cover reflected, stored and DOM-based script injection, and boolean, union, time and error based SQL injection.

## Tools

| Tool | Use | State |
| --- | --- | --- |
| PHPUnit, Larastan, Pint | Every milestone | In use |
| Composer audit, npm audit | Every milestone and before release | In use |
| Gitleaks 8.30.1 | Secrets in files and history | In use. MIT. Official GitHub release, checksum verified. |
| Semgrep Community Edition 1.190.0 | Static security rules | In use. LGPL-2.1, from PyPI. Its rules have their own license, which allows internal use. |
| OWASP ZAP | Staging scan in M012 | Not installed, needs approval. Requires Java. |

Run both with `./scripts/security-scan.sh`. They are installed inside `.tools/`, without sudo, and ignored by Git.

## Manual tests

Each milestone: read every new route, query and view against the checklist; try each new form with changed, missing and repeated values; repeat protected requests as another user, a lower role and a guest.
