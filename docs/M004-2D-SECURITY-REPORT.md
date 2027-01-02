# M004.2D security report

2 January 2027. Dashboard K is ready for the owner's review. **It is not approved.**

## Gate

| Check | Result |
| --- | --- |
| `composer check` | Pint passed. PHPStan passed. 145 tests, 2871 assertions. |
| `composer security` | Composer audit: no advisories. npm audit: 0 vulnerabilities. 35 tests, 187 assertions. |
| Gitleaks 8.30.1 | No leaks in Git history or in tracked and new files. |
| Semgrep 1.190.0 | 0 findings on tracked files, and 0 findings on the new dashboard source files. |
| `docs/SECURITY-CHECKLIST.md` | Recorded in `SECURITY-FINDINGS.md`. |

## New surface

- `GET /admin/search` requires administrator authentication, confirmed two-factor authentication, the product view policy, a validated query and a 30-per-minute throttle.
- Dashboard preview routes for rejected designs are no longer registered.
- Catalogue audit records may now store the catalogue name with the slug. Passwords, tokens and payment details are still excluded.

## Not tested

Windows, OWASP ZAP, HTTPS, photograph contrast and a screen-reader review. axe colour-contrast reported 22 incomplete nodes and 0 violations.

No Critical, High or Medium finding was opened. SF-010 still blocks a public shop.
