# M003: Security Report

2 January 2027. Gate against `.cursor/rules/security.mdc` and `SECURITY-CHECKLIST.md`.

**Result: no new Critical or High finding was introduced by M003.** SF-010 remains a release blocker for a public shop. PHP 8.2 stays local-development only. The owner later marked M003 **APPROVED FOR LOCAL DEVELOPMENT**. That approval does not make the shop ready for public use. Production PHP compatibility, Windows verification, placeholder images and sample product data remain outstanding.

## Attack surface

| Surface | Notes |
| --- | --- |
| `GET /` | Official homepage in local and testing. Production returns a closed page and does not load sample products. |
| Query string on `/` | Ignored. Hostile values are not reflected. The homepage does not query the database. |
| `POST /` | 405. GET never changes data. |
| Enquiry preview | No personal fields. Nothing is stored. |
| Personalisation field | Browser-only. Not submitted. |
| Static export script | Local/testing only. Writes ignored `/deploy/homepage-design-a`. Does not upload. |
| Design previews | Still local/testing only. Production still refuses them. |

No new upload, job, mailer, payment or admin route was added.

## Checklist

| # | Review | Result |
| --- | --- | --- |
| 1 | New attack surface | `GET /` now serves the Design A homepage locally. Production serves a closed page. Query input is ignored. |
| 2 | Authentication and authorization | Not applicable: no accounts or protected shop routes yet. |
| 3 | Input validation | Homepage has no stored form. Hostile query strings were refused or ignored in tests. |
| 4 | Database queries | Homepage requests issued no database queries. |
| 5 | Output escaping | New views use escaped Blade only. Homepage markup test found no inline script, inline style or `javascript:` URL. |
| 6 | Dependencies | `composer audit --locked`: no advisories. `npm audit`: 0 vulnerabilities. No new packages. |
| 7 | Regression tests | `composer check`: 68 passed, 2480 assertions. `composer security`: 20 passed, 135 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or in tracked and new files. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010, SF-011 and SF-012 remain. Production shop is still blocked. |

## Automated results

| Check | Result |
| --- | --- |
| `composer check` | Pass. Pint, Larastan level 8, 68 tests, 2480 assertions |
| `composer security` | Pass. Composer audit clean, npm audit clean, 20 security tests, 135 assertions |
| Gitleaks 8.30.1 | No leaks |
| Semgrep 1.190.0 | After staging, 264 tracked files: 0 findings. A second scan of the new homepage PHP and JavaScript files also found 0 issues. |
| Homepage production test | Sample product names are absent. `Mock\HomepageSource` throws in production |
| Export scan | Package had no `.env`, PHP, Git metadata, `thulika.localhost`, `127.0.0.1`, `/dev/design-system`, `APP_KEY` or `DB_PASSWORD` |
| CSP | Homepage responses keep the existing policy with no `unsafe-inline` or `unsafe-eval` |
| `robots.txt` and meta robots | `Disallow: /` and `noindex, nofollow` |

## Tests added

`tests/Feature/HomepageTest.php` checks Design A content, sample labelling, heading count, Open Graph tags, clean markup, ignored hostile query input, POST 405, production refusal of sample data, and that B–F previews still open locally.

## Not tested

- OWASP ZAP or any scan of a public host
- Windows browser rendering
- A production PHP version
- Upload of the Design A export. InfinityFree work is deferred.
- Manual penetration testing beyond the checks above

Passing tests does not mean the application is secure.
