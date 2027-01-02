# Security Findings

## Open

| ID | Severity | Finding | Action |
| --- | --- | --- | --- |
| SF-010 | High in production | PHP 8.2 security support ends 31 December 2026; Laravel 12's ends 24 February 2027 | **Release blocker.** Permitted by the owner for local development only. |
| SF-011 | Medium, outside this project | Apache serves `/var/www/html/phpinfo.php` and `medigrid_V2.zip`, and listens on all interfaces. The first reveals server details; the archive's contents were not examined. | Owner to delete or move them |
| SF-012 | Informational, outside this project | FTP (21), Samba (139, 445) and port 7070 listen on all interfaces. The firewall was not checked. | Owner to confirm they are needed. Never on a production server. |

## Accepted or by design

| ID | Severity | Finding | Reason |
| --- | --- | --- | --- |
| SF-014 | Low | Laravel skips the trusted host check when `APP_ENV=local` | Local only; the development server listens on 127.0.0.1. Staging must not use `local`. |
| SF-015 | Low | Each local database user has schema rights on its own database, including CREATE, ALTER and DROP | Needed for migrations. Production uses separate accounts. The development user cannot open the test database, and the test user cannot open the development database. Before production, review privileges again and separate runtime rights from migration rights wherever practical. |
| SF-016 | Informational | The `XSRF-TOKEN` cookie is readable by scripts | Laravel's design. It is not the session cookie, which is HttpOnly. |

## Fixed

| ID | Severity | Finding | Fix |
| --- | --- | --- | --- |
| SF-001 | Medium | A fake `Host` header changed asset links to the attacker's domain. It would have affected password reset links later. | Trusted host check. Fake hosts now get 400 in production mode. |
| SF-002 | Medium | No security headers | `SecurityHeaders` middleware |
| SF-003 | Medium | Session cookies were not forced to be `Secure` in production | Secure by default when `APP_ENV=production` |
| SF-004 | Low | Laravel's default signed storage routes were active, including an upload route | Disabled; now 404 |
| SF-005 | Low | Default CORS allowed any origin on `api/*`. No such route existed. | CORS closed |
| SF-006 | Low | Database username fell back to `root` | Fallback removed; root refused at startup |
| SF-007 | Low | `X-Powered-By` revealed the PHP version | Removed from application responses. Server-level headers are covered in `PRODUCTION-SECURITY.md`. |
| SF-008 | Low | Sessions used PHP object serialization | JSON serialization |
| SF-009 | Low | npm packages could run code during installation | `ignore-scripts=true`; build verified |
| SF-013 | Informational | No dedicated secret scanner or security static analysis had been run | Gitleaks and Semgrep installed inside the project and run |
| SF-017 | Low | npm could install a package version published minutes ago (Semgrep) | `min-release-age=7`. **Only npm 11.10 and later obey it; this machine has 9.2.0**, so the lock file remains the protection here. |
| SF-018 | Informational | An all-zero test key in `phpunit.xml` looked like a credential (Semgrep) | False alarm, but removed. Tests use the key in the local `.env`. |
| SF-019 | Low | A malformed address, `?direction[]=x`, caused a server error on the local design page | Only plain text is accepted; tested. Never reachable in production. |

## Gate record: M001, 29 December 2026

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Two GET routes: the holding page and `/up` |
| 2 | Authentication and authorization | Not applicable: no accounts or protected routes yet |
| 3 | Input validation | Not applicable: no input is accepted |
| 4 | Database queries | None in our code |
| 5 | Output escaping | One view, all output escaped |
| 6 | Dependencies | Composer and npm audits: no known issues |
| 7 | Tests | 24 passed, 61 assertions. Bad code planted on purpose was caught by all nine source checks. |
| 8 | Secrets | Pattern search of files and Git history: none found. Not a dedicated scanner. |
| 9 | Findings | 16 recorded, 9 fixed |
| 10 | Remaining risk | Open items above |

Live checks on our local server: fake hosts and `X-Forwarded-Host`, path traversal, unsupported methods, error page leakage, production cookies and headers. The page keeps its styling under the CSP with the Vite development server.

Not tested: blocking of injected scripts in a real browser, anything behind login, forms, uploads or checkout (none exist), HTTPS, a real production server.

**Gate result:** no open Critical or High finding applies to local development. SF-010 blocks public release. Awaiting the owner's approval.

## Gate record: M002, 29 December 2026

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | One new GET route, `/dev/design-system`, local and testing only. It reads two query values. |
| 2 | Authentication and authorization | No accounts yet. Production does not register the route and refuses it if a route cache carries it over; both tested. |
| 3 | Input validation | `direction` and `logo` accept listed values only; anything else gives the default. Tested with path, script and list input. |
| 4 | Database queries | None |
| 5 | Output escaping | All Blade output escaped. No inline scripts, styles or style attributes; tested. |
| 6 | Dependencies | 10 npm packages added, licenses in `INSTALLATION.md`. Composer packages unchanged. Both audits: no known issues. |
| 7 | Tests | 36 passed, 676 assertions, including all M001 tests. Pint and Larastan level 8 pass. |
| 8 | Secrets | Gitleaks: no leaks in history or files. Semgrep: 346 rules on 168 files, 0 findings. |
| 9 | Findings | SF-019 found and fixed |
| 10 | Remaining risk | SF-010, SF-011 and SF-012 are still open |

Browser check in Chrome: 266 of 266 passed. No CSP violation, console error or outside request on any page. An injected inline script and an inline style were both blocked by the policy.

Not tested: other browsers, real phones, screen readers, text contrast over photographs (axe-core cannot measure it; judged by eye), HTTPS, a real production server.

**Gate result:** no open Critical or High finding applies to local development. SF-010 blocks public release. Awaiting the owner's approval.

## Gate record: M002.1, 31 December 2026

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Two new GET routes, `/dev/design-system/compare` and `/dev/design-system/preview/{concept}`, local and testing only. Inputs: `concept` in the path and `view` in the query. |
| 2 | Authentication and authorization | No accounts yet. Production does not register the routes and refuses cached ones; both tested. |
| 3 | Input validation | `concept` is limited to six values in the route and bound to an enum. `view` is compared with one fixed value. Hostile input tested. |
| 4 | Database queries | None. A test confirms hostile input causes no query. |
| 5 | Output escaping | All Blade output escaped. Scripts write text only. No inline scripts or styles; tested. |
| 6 | Dependencies | Seven Fontsource font packages, OFL-1.1. Composer packages unchanged. Both audits: no known issues. |
| 7 | Tests | 56 passed, 2217 assertions. `composer security`: 18 passed. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Semgrep 1.190.0: 346 rules on 213 files, 0 findings. |
| 9 | Findings | None new |
| 10 | Remaining risk | SF-010, SF-011 and SF-012 remain open |

| Protection | State |
| --- | --- |
| XSS escaping, no inline code, safe DOM writes | Tested |
| CSP, including blocked inline script and style in Chrome | Tested. Policy unchanged. |
| SVG safety for logos and artwork | Tested |
| Development routes absent in production | Tested |
| Secrets and dependency audits | Tested |
| SQL injection | Only the absence of queries and raw SQL is tested. Feature tests start in M005. |
| CSRF | Only the route check exists. No state-changing routes yet. |
| Authentication, access control, uploads, checkout | Not applicable yet |

Not tested: other browsers, HTTPS, a real production server, an active scan with OWASP ZAP.

**Gate result:** no open Critical or High finding applies to local development. SF-010 blocks public release. Awaiting the owner's approval.

## Gate record: M002.2, 31 December 2026

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Dedicated Apache host for `thulika.localhost`. Default host denies the project folder. |
| 2 | Authentication and authorization | No accounts yet. Design routes remain local-only. |
| 3 | Input validation | Unchanged from M002.1 |
| 4 | Database queries | Application still has no feature queries. Tests now open `thulika_test` as `thulika_test`. Administrator SQL created only the approved databases and users. |
| 5 | Output escaping | Unchanged. Browser checks passed on the Apache host. |
| 6 | Dependencies | Composer and npm audits: no known issues. GitHub Actions pinned to commit SHAs. |
| 7 | Tests | 62 passed, 2250 assertions. `composer security`: 20 passed. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Semgrep 1.190.0: 0 findings. `.env` and `.env.testing` are ignored by Git. |
| 9 | Findings | SF-011 confirmed still present on the default host. Not a Thulika regression. |
| 10 | Remaining risk | SF-010, SF-011, SF-012. XAMPP, Laragon, WSL2, reboot and another-device access pending. |

| Protection | State |
| --- | --- |
| Default host cannot read Thulika source, `.env`, Git, logs, docs or setup scripts | Tested, 403 |
| Thulika host serves only `public/` | Tested |
| phpMyAdmin remains on localhost and is refused on `thulika.localhost` | Tested |
| Apache group cannot write application source | Permission bits checked |
| Development user cannot open the test database; test user cannot open the development database | Tested |
| Tests refuse the development database and user | Tested |
| Windows PHP 8.2 CI | Passed. Does not prove XAMPP or Laragon. |
| Windows XAMPP / Laragon / WSL2 runtime | Not tested |

Not tested: another device on the LAN, reboot, HTTPS, production, live Apache rollback.

**Gate result:** no open Critical or High finding was introduced by this local Apache setup. SF-010 blocks public release. SF-011 remains an owner action. The server is not production-ready.

**Owner decision, 31 December 2026:** APPROVED FOR LOCAL DEVELOPMENT — PENDING PLATFORM AND ENVIRONMENT VERIFICATION. Reboot persistence, Windows XAMPP, Windows Laragon, WSL2, another-device isolation and SF-011 are not marked as passed.

## Gate record: M002.4, 1 January 2027

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | No new public Laravel routes. A local export command writes an ignored static package. Full Laravel on InfinityFree was rejected because `htdocs` cannot isolate `public/`. |
| 2 | Authentication and authorization | No accounts, registration, checkout or orders in the demonstration package. |
| 3 | Input validation | The export takes no visitor input. Local preview routes remain local and testing only. |
| 4 | Database queries | No new application queries. The export renders existing local pages. |
| 5 | Output escaping | Existing Blade escaping is preserved. The demonstration notice is fixed text. |
| 6 | Dependencies | Composer and npm audits: no known issues. No new packages. |
| 7 | Tests | 62 passed, 2252 assertions. `composer security`: 20 passed, 135 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Semgrep 1.190.0: 0 findings, including the export script. The package scan found no `.env`, PHP, Git metadata, `APP_KEY` or database password. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a real public shop. InfinityFree itself was not tested, because nothing was published. |

| Check | Result |
| --- | --- |
| Package has no PHP, `.env`, Git metadata, Laravel source, docs or dumps | Pass |
| Package has no `thulika.localhost`, `127.0.0.1`, `localhost` or `/dev/design-system` | Pass |
| HTML, JavaScript and `.htaccess` stay inside InfinityFree size limits | Pass |
| Comparison page and designs A–F open from the static package on `127.0.0.1` | Pass |
| Desktop and phone-width layouts reviewed locally | Pass |
| Live local Apache site still serves `http://thulika.localhost` | Pass |
| Ubuntu Apache exposed, port-forwarded or tunnelled | Not done |

Not tested: an InfinityFree account, file upload, live HTTPS on `thulikahampers.gt.tc`, Windows export, other browsers, and an active scan of a public host.

**Gate result:** no open Critical or High finding was introduced by this static demonstration work. SF-010 still blocks a real production shop. The demonstration package is ready for the owner's review and has not been published.

## Gate record: M002.4 automated upload attempt, 1 January 2027

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Local FTPS deploy scripts were added. No new Laravel routes. The scripts refuse plain FTP and do not delete unrelated remote files. |
| 2 | Authentication and authorization | No shop accounts. The FTP password is requested only after explicit FTPS is confirmed, then kept out of Git. |
| 3 | Input validation | Host, port, username and remote directory are checked before upload. |
| 4 | Database queries | None. |
| 5 | Output escaping | The scripts print file names and progress, never the password. |
| 6 | Dependencies | Composer and npm audits: no known issues. No new packages. `curl`, PHP cURL and FileZilla were already installed. `lftp` was not installed. |
| 7 | Tests | 62 passed, 2257 assertions. `composer security`: 20 passed, 135 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Semgrep 1.190.0: 0 findings. No FTP password is in the repository. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a real public shop. The demonstration was not uploaded because outbound FTP port 21 timed out from this machine. |

| Check | Result |
| --- | --- |
| `https://thulikahampers.gt.tc` reachable | Yes. InfinityFree placeholder is still shown |
| Certificate for `*.gt.tc` | Valid, expires 17 February 2027 |
| Designs A–F on the public host | Not present. Upload did not occur |
| Outbound FTPS to `ftpupload.net:21` | Timed out again after the owner supplied FTP username, hostname, port and `/htdocs/`. Password was not requested |
| Website IP `185.27.134.127` | Reachable on HTTPS. Not used as the FTP host |
| Local Apache still local | Pass |

Not tested: a successful FTPS login, file upload, public design pages, Windows deploy, and rollback on the live host.

**Gate result:** no open Critical or High finding was introduced by the deploy scripts. The public demonstration is not live. SF-010 still blocks a real production shop.

## Gate record: M003, 2 January 2027

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | `GET /` serves the Design A homepage locally. Production returns a closed page. Query strings are ignored. The enquiry preview stores nothing. |
| 2 | Authentication and authorization | Not applicable: no accounts or protected shop routes yet. |
| 3 | Input validation | No stored homepage form. Hostile query strings were ignored and not reflected. |
| 4 | Database queries | Homepage requests issued none. |
| 5 | Output escaping | New views use escaped Blade only. No inline script or style. |
| 6 | Dependencies | Composer and npm audits: no known issues. No new packages. |
| 7 | Tests | 68 passed, 2480 assertions. `composer security`: 20 passed, 135 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks. Semgrep 1.190.0 after staging: 264 files, 0 findings. A second scan of the new homepage PHP and JavaScript files: 0 findings. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a real public shop. Windows homepage rendering and a public scan were not tested. |

**Gate result:** M003 is ready for the owner's visual review. It is not approved. SF-010 still blocks a real production shop.

**Owner decision, 2 January 2027:** APPROVED FOR LOCAL DEVELOPMENT. Design A remains the official visual foundation. SF-010, production PHP compatibility, Windows verification, placeholder images and sample product data remain outstanding. This approval does not authorise a public shop. InfinityFree work is deferred.

## Gate record: M004, 2 January 2027

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Local shop, media, administrator sign-in, two-factor setup and catalogue admin. Production returns 404 for those routes. |
| 2 | Authentication and authorization | Fortify, administrator roles, two-factor authentication, policies, guest and customer refusal. |
| 3 | Input validation | Form Requests and allowlisted filters, sorts and statuses. |
| 4 | Database queries | Bound Eloquent queries. Search wildcards escaped. No raw SQL. |
| 5 | Output escaping | Escaped Blade. Hostile search terms and stored names tested. |
| 6 | Dependencies | Laravel Fortify added. Composer and npm audits: no known issues. |
| 7 | Tests | 93 passed, 2568 assertions. `composer security`: 30 passed, 173 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or project source. Semgrep 1.190.0: 0 findings on tracked files and on 106 untracked M004 files. |
| 9 | Findings | No new Critical, High or Medium finding. The media directory permission issue found during local review was corrected. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows verification, ZAP and a live admin-form submit after two-factor authentication were not completed. |

**Gate result:** M004 is ready for the owner's visual and functional review. It is not approved. SF-010 still blocks a real production shop.

## Gate record: M004.1, 2 January 2027

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Occasion, collection and inventory administration, restore, image order, account pages. Production returns 404 for those routes. |
| 2 | Authentication and authorization | Fortify, administrator roles, two-factor authentication, catalogue policies, guest and customer refusal. |
| 3 | Input validation | Form Requests and allowlisted filters, sorts, page sizes, stock reasons and image order. |
| 4 | Database queries | Bound Eloquent queries. Search wildcards escaped. No raw SQL. |
| 5 | Output escaping | Escaped Blade. Hostile search terms and stored occasion names tested. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 104 passed, 2632 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or application source directories. Semgrep 1.190.0: 0 findings on tracked files, 42 untracked implementation files and 34 modified tracked files. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows verification, ZAP and a production scan were not completed. |

**Gate result:** M004.1 is ready for the owner's visual and functional review. It is not approved. SF-010 still blocks a real production shop.

## Gate record: M004.1 Tailwind restoration, 2 January 2027

A Bootstrap 5 migration was started in the working tree and then cancelled. The uncommitted Bootstrap files were restored from the M004.1 commit without a Git reset. Tailwind CSS 4 remains the official frontend. Administration pages then received reusable Blade components. The attack surface did not grow.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | No new routes, uploads, jobs or integrations. |
| 2 | Authentication and authorization | Unchanged. Catalogue pages still require an administrator, two-factor authentication and policies. |
| 3 | Input validation | Unchanged. Filters, sorts, page sizes, stock reasons and image order remain allowlisted. |
| 4 | Database queries | No new queries. No raw SQL. |
| 5 | Output escaping | New Blade components use escaped output only. No `{!! !!}`, `innerHTML` or inline scripts. |
| 6 | Dependencies | Bootstrap is not installed. Tailwind CSS 4 remains. Composer and npm audits: no known issues. |
| 7 | Tests | 104 passed, 2632 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or application source directories. Semgrep 1.190.0: 0 findings on tracked files and on the new Blade components. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows verification, ZAP, HTTPS and a production PHP version were not tested. |

**Gate result:** M004.1 remains ready for the owner's visual and functional review. It is not approved. SF-010 still blocks a real production shop. M005 has not started.

## Gate record: M004.1 approval evidence, 2 January 2027

This review added regression tests for occasion and collection lifecycle, administration contrast pairs and concurrent stock adjustments. No new routes or packages were added. Design A was not redesigned.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | No new routes, uploads, jobs or integrations. The concurrent stock script refuses any database other than `thulika_test`. |
| 2 | Authentication and authorization | Unchanged. Catalogue pages still require an administrator, two-factor authentication and policies. |
| 3 | Input validation | Unchanged. |
| 4 | Database queries | Concurrent test uses Eloquent and `lockForUpdate`. No raw SQL. |
| 5 | Output escaping | Unchanged. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 130 passed, 2719 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or in `docs`, `tests` and `scripts`. Semgrep 1.190.0: 0 findings on the new tests, scripts and evidence documents. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS, photograph contrast and two live browser stock sessions were not tested. |

**Gate result:** M004.1 remains ready for the owner's visual and functional review. It is not approved. M005 has not started.

## Gate record: M004.2, 2 January 2027

This review added local login and dashboard design previews. The official sign-in page and dashboard were left unchanged. No design was selected.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Local comparison, login preview and dashboard preview routes. Production returns 404. Dashboard previews check the environment before any sign-in redirect. |
| 2 | Authentication and authorization | Dashboard previews require an administrator, confirmed two-factor authentication and the product view policy. Guests are redirected. Customers receive 403. |
| 3 | Input validation | Preview names and device values are allowlisted. Login posts to the existing Fortify route. |
| 4 | Database queries | Bound Eloquent queries for catalogue figures. No raw SQL. |
| 5 | Output escaping | Escaped Blade. Preview markup tests reject inline scripts and styles. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 142 passed, 2853 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Gitleaks 8.30.1: no leaks in Git history or in `docs`, `tests`, `scripts`, `app` and `resources`. Semgrep 1.190.0: 0 findings on the M004.2 files. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS, photograph contrast and a screen-reader review were not tested. |

**Gate result:** M004.2 is ready for the owner's visual review. It is not approved. M004.1 remains unapproved. M005 has not started.

## Gate record: M004.2A, 2 January 2027

Login Design A became the official authentication design. Dashboard Designs A, B and C were removed from the active comparison. New dashboard previews D to G remain local and protected. The official dashboard was left unchanged.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Authentication views restyled. Login preview routes removed. Dashboard preview routes remain local and allowlisted to D–G. |
| 2 | Authentication and authorization | Fortify, two-factor authentication, rate limits and password confirmation remain. Dashboard previews still require an administrator and confirmed two-factor authentication. |
| 3 | Input validation | Existing authentication field names and Fortify validation remain. |
| 4 | Database queries | Bound Eloquent queries for catalogue figures. No raw SQL. |
| 5 | Output escaping | Escaped Blade. Two-factor QR output remains a data URI from the existing helper. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 143 passed, 2871 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Screenshots contain no passwords, QR codes or recovery codes. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS and a screen-reader review were not tested. |

**Gate result:** M004.2A is ready for dashboard visual review. It is not approved. M004.1 remains unapproved. M005 has not started.

## Gate record: M004.2C, 2 January 2027

Login A+ became the official authentication design pending implementation approval. The later owner reference updated the photograph and presentation only. Authentication logic was not changed. The official dashboard, Design A and InfinityFree were left unchanged.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Authentication views restyled. No new routes. |
| 2 | Authentication and authorization | Fortify, two-factor authentication, rate limits and password confirmation remain. |
| 3 | Input validation | Existing authentication field names and Fortify validation remain. |
| 4 | Database queries | No new queries. No raw SQL. |
| 5 | Output escaping | Escaped Blade. No inline scripts or styles. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 144 passed, 2890 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Screenshots contain no passwords, QR codes or recovery codes. Gitleaks 8.30.1 found no leaks. Semgrep 1.190.0 reported 0 findings. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS and a screen-reader review were not tested. |

**Gate result:** M004.2C is ready for the owner's implementation review. It is not approved. M004.1 remains unapproved. M005 has not started.

## Gate record: M004.2D, 2 January 2027

Dashboard K became the official administration dashboard pending owner approval. Rejected dashboard preview routes were removed. Login A+, Design A and InfinityFree were left unchanged.

| # | Review | Result |
| --- | --- | --- |
| 1 | Attack surface | Official dashboard restyled. New `GET /admin/search` route, throttled and administrator-only. Rejected dashboard preview routes are no longer registered. |
| 2 | Authentication and authorization | Dashboard and search require administrator authentication, confirmed two-factor authentication and catalogue policies. Guests are redirected. Customers receive 403. |
| 3 | Input validation | Search uses `AdminSearchRequest`: optional string, maximum 80 characters. |
| 4 | Database queries | Bound Eloquent queries. LIKE wildcards are escaped. No raw SQL. Official dashboard load uses 8 queries. |
| 5 | Output escaping | Escaped Blade. Charts are SVG. No inline scripts or styles. Audit activity shows catalogue names only. |
| 6 | Dependencies | No new packages. Composer and npm audits: no known issues. |
| 7 | Tests | 145 passed, 2871 assertions. `composer security`: 35 passed, 187 assertions. |
| 8 | Secrets | Screenshots contain no passwords, QR codes or recovery codes. Gitleaks 8.30.1 found no leaks. Semgrep 1.190.0 reported 0 findings, including the new dashboard files. |
| 9 | Findings | No new Critical, High or Medium finding. |
| 10 | Remaining risk | SF-010 still blocks a public shop. Windows, ZAP, HTTPS and a screen-reader review were not tested. axe reported 22 colour-contrast nodes as incomplete. |

**Gate result:** M004.2D is ready for the owner's review. It is not approved. M004.1 remains unapproved. M005 has not started.
