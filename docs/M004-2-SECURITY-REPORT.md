# M004.2: Security Report

2 January 2027. Gate against `.cursor/rules/security.mdc` and `SECURITY-CHECKLIST.md`.

**Result: no new Critical, High or Medium finding was introduced by M004.2.** SF-010, SF-011 and SF-012 remain open. Passing tests does not mean the application is secure. This is not a production-ready release. M004.1 and M004.2 remain unapproved.

## Attack surface added

| Surface | Protection |
| --- | --- |
| `/dev/m004-2` comparison | Registered only in `local` and `testing`. `LocalOnly` returns 404 otherwise. `noindex`. |
| `/dev/m004-2/login/{design}` | Same local lock. Design names are allowlisted. Forms post to the existing Fortify login route with CSRF. |
| `/dev/m004-2/dashboard/{design}` | `LocalAdminPreview` returns 404 outside local and testing before any sign-in redirect. Then it requires a signed-in, active administrator with confirmed two-factor authentication, and `viewAny` on products. |
| Device preview query | Allowlisted to `desktop`, `tablet` and `mobile`. Other values are ignored. |
| Disposable browser administrator | Created only in local development. Credentials stay in a mode-0600 file outside the repository. |

## Review

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Local preview routes only. No uploads, jobs or new authentication features. |
| 2 | Authentication and authorization | Dashboard previews keep administrator, two-factor and catalogue policy checks. Guests, customers and administrators without two-factor authentication are refused. |
| 3 | Input validation | Preview names and device values are allowlisted. Login still uses Fortify validation. |
| 4 | Database queries | Dashboard previews use bound Eloquent queries. No raw SQL. |
| 5 | Output escaping | Preview Blade uses escaped output. Login and dashboard markup tests reject inline scripts and styles. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 142 passed, 2853 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Screenshots contain no passwords, QR codes or recovery codes. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS, photograph contrast and a screen-reader review were not completed. |

## Preserved controls

Mandatory two-factor authentication, CSRF protection, login rate limiting, authorization policies, secure sessions, Content Security Policy, password confirmation, secure logout and the existing database account rules remain in place. Visual previews do not weaken those controls.
