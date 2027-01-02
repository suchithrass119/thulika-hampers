# M004.2: Premium login and dashboard design previews

2 January 2027. This pack records the first M004.2 comparison. M004.2A later approved Login Design A and replaced the dashboard alternatives. See `M004-2A-DESIGN-REVISION.md`. **M004.1 and M004.2 remain unapproved.**

The official administrator sign-in page and the official administration dashboard remain the current implementations. The six alternatives below are local previews for visual comparison.

Tailwind CSS 4 remains the official frontend. Bootstrap was not introduced. Design A remains the customer-facing homepage. InfinityFree was not modified.

## Local preview addresses

These addresses work on the local Apache site only. Production returns 404.

| Preview | Address |
| --- | --- |
| Comparison | [http://thulika.localhost/dev/m004-2](http://thulika.localhost/dev/m004-2) |
| Login A, Luxury Split Screen | [http://thulika.localhost/dev/m004-2/login/login-a](http://thulika.localhost/dev/m004-2/login/login-a) |
| Login B, Royal Burgundy | [http://thulika.localhost/dev/m004-2/login/login-b](http://thulika.localhost/dev/m004-2/login/login-b) |
| Login C, Modern Minimalist | [http://thulika.localhost/dev/m004-2/login/login-c](http://thulika.localhost/dev/m004-2/login/login-c) |
| Dashboard A, Executive Professional | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-a](http://thulika.localhost/dev/m004-2/dashboard/dashboard-a) |
| Dashboard B, Luxury Business | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-b](http://thulika.localhost/dev/m004-2/dashboard/dashboard-b) |
| Dashboard C, Modern Business Analytics | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-c](http://thulika.localhost/dev/m004-2/dashboard/dashboard-c) |
| Official sign-in, unchanged | [http://thulika.localhost/login](http://thulika.localhost/login) |
| Official dashboard, unchanged | [http://thulika.localhost/admin](http://thulika.localhost/admin) |
| Customer homepage, Design A unchanged | [http://thulika.localhost/](http://thulika.localhost/) |

Each comparison card also offers full-screen, desktop, tablet and mobile preview links. Device links add an allowlisted `device` query. Content Security Policy denies framing, so the comparison page uses those full-page links.

Dashboard previews require an administrator account and confirmed two-factor authentication. A guest is sent to the official sign-in page.

## Design comparison

| Alternative | Direction |
| --- | --- |
| Login A | Full-screen split layout, gift photography, deep burgundy overlay, ivory sign-in panel, champagne accents, password visibility toggle, remember me, burgundy sign-in button. |
| Login B | Full-screen deep burgundy field, champagne card, centred form, restrained glow. |
| Login C | Warm ivory page, gift-inspired circle, minimal form, generous spacing. |
| Dashboard A | Structured operations view: welcome, date, compact catalogue counts, product status, categories, inventory, low-stock alerts, recent products, recent activity, quick actions. |
| Dashboard B | Welcome banner, burgundy statistics, product photographs, featured products, collections, inventory alerts, activity timeline, quick actions. |
| Dashboard C | Compact welcome, live catalogue KPI cards, CSS and SVG distribution charts, low-stock table, recent products, recent administrator activity, shortcuts. |

All six previews use the Thulika palette: deep burgundy, wine red, crimson, warm ivory, champagne and soft blush.

Login previews post to the existing Fortify sign-in route with CSRF protection. They keep the current two-factor challenge after a successful password check. Remember me is already supported by Fortify and is shown on the preview forms. The official sign-in page still omits that checkbox.

Dashboard figures come from the local catalogue database. Sales, revenue, customer and order statistics are absent. Demonstration products remain marked as samples.

The selected login design will later extend to the two-factor challenge, two-factor setup, recovery-code sign-in, password confirmation and password recovery. Those official screens stay on the current design until a login alternative is chosen.

The approved administration sidebar, top navigation, catalogue management pages and reusable administration components remain in place. Dashboard previews reuse that chrome.

## Screenshots

Taken in Google Chrome on `http://thulika.localhost`. Dashboard captures used a disposable preview administrator. That account was removed afterwards. No passwords, QR codes or recovery codes appear in these files.

Desktop captures are 1440px. Tablet captures are 768px. Mobile captures are 375px.

| View | Desktop | Tablet | Mobile |
| --- | --- | --- | --- |
| Comparison | `docs/m004-2-designs/compare-1440.png` | `docs/m004-2-designs/compare-768.png` | `docs/m004-2-designs/compare-375.png` |
| Login A | `docs/m004-2-designs/login-a-1440.png` | `docs/m004-2-designs/login-a-768.png` | `docs/m004-2-designs/login-a-375.png` |
| Login B | `docs/m004-2-designs/login-b-1440.png` | `docs/m004-2-designs/login-b-768.png` | `docs/m004-2-designs/login-b-375.png` |
| Login C | `docs/m004-2-designs/login-c-1440.png` | `docs/m004-2-designs/login-c-768.png` | `docs/m004-2-designs/login-c-375.png` |
| Dashboard A | `docs/m004-2-designs/dashboard-a-1440.png` | `docs/m004-2-designs/dashboard-a-768.png` | `docs/m004-2-designs/dashboard-a-375.png` |
| Dashboard B | `docs/m004-2-designs/dashboard-b-1440.png` | `docs/m004-2-designs/dashboard-b-768.png` | `docs/m004-2-designs/dashboard-b-375.png` |
| Dashboard C | `docs/m004-2-designs/dashboard-c-1440.png` | `docs/m004-2-designs/dashboard-c-768.png` | `docs/m004-2-designs/dashboard-c-375.png` |
| Official sign-in | `docs/m004-2-designs/official-login-1440.png` | | |
| Official dashboard | `docs/m004-2-designs/official-dashboard-1440.png` | | |
| Design A homepage | `docs/m004-2-designs/official-home-1440.png` | | |

The measurement record is `docs/m004-2-designs/report.json`.

## Responsive, contrast and motion checks

Overflow was measured at 320, 375, 390, 768, 1024, 1440 and 1920 pixels for the comparison page, the six previews, the official sign-in page and the official dashboard. Page-level overflow failures: **0**.

Colour contrast:

| Page | axe-core violations | Incomplete checks | Completed passes |
| --- | --- | --- | --- |
| Comparison | 0 | 0 | 48 |
| Login A | 0 | 2, photograph and overlay | 11 |
| Login B | 0 | 2, decorative field | 10 |
| Login C | 0 | 0 | 11 |
| Dashboard A | 0 | 0 | 125 |
| Dashboard B | 0 | 3, photograph tiles | 87 |
| Dashboard C | 0 | 0 | 113 |
| Official sign-in | 0 | 0 | 10 |
| Official dashboard | 0 | 0 | 82 |
| Design A homepage | 0 | 27, photograph overlays as before | 79 |

Measured preview text pairs in PHPUnit met WCAG AA.

Keyboard: Login A skip link, labelled fields, remember-me checkbox and password toggle were present. The toggle received focus, changed the password field to text, and set `aria-pressed` to true.

Reduced motion: Login B and Login C run their decorative motion only when `prefers-reduced-motion` is not `reduce`. GSAP entrance motion is skipped when that preference is set. Login B reported the reduced-motion media query as matched under emulation.

## Performance

Measured locally through the Laravel HTTP kernel on PHP 8.2.37 with the local demonstration catalogue. Times vary between runs.

| Address | Status | Queries | Time |
| --- | --- | --- | --- |
| `/` | 200 | 14 | 58.8 ms |
| `/login` | 200 | 0 | 3.6 ms |
| `/dev/m004-2` | 200 | 0 | 1.5 ms |
| `/dev/m004-2/login/login-a` | 200 | 0 | 1.5 ms |
| `/dev/m004-2/login/login-b` | 200 | 0 | 1.1 ms |
| `/dev/m004-2/login/login-c` | 200 | 0 | 1.1 ms |
| `/admin` | 200 | 14 | 27.2 ms |
| Dashboard A preview | 200 | 24 | 18.8 ms |
| Dashboard B preview | 200 | 24 | 15.6 ms |
| Dashboard C preview | 200 | 24 | 15.5 ms |

The extra dashboard-preview queries load categories, collections, product photographs and catalogue activity for the alternative layouts.

## Security verification

| Check | Result |
| --- | --- |
| `composer check` | 142 tests, 2853 assertions. Pint and Larastan passed. |
| `composer security` | 35 tests, 187 assertions. Composer and npm audits reported no known issues. |
| Preview tests | `tests/Feature/M0042PreviewTest.php` covers comparison, login forms, dashboard authentication, hostile names, read-only methods, production 404 and contrast pairs. |
| Guest dashboard preview | Redirects to `/login`. |
| Customer dashboard preview | 403. |
| Administrator without two-factor authentication | Redirects to the two-factor setup page. |
| Production | Preview routes are unregistered, and a cached local route still returns 404. |
| CSRF, headers, CSP, session cookie | Unchanged. Preview responses send the existing security headers and `X-Robots-Tag: noindex, nofollow`. |
| Gitleaks 8.30.1 | No leaks in Git history or in `docs`, `tests`, `scripts`, `app` and `resources`. |
| Semgrep 1.190.0 | 0 findings on the M004.2 application, view, script, test and preview files. |

The official login rate limit, two-factor requirement, password confirmation, logout and catalogue policies remain in force. Preview login forms submit to the existing sign-in route, so throttling still applies.

## Remaining untested items

- Windows browsers
- Screen-reader review
- Keyboard-only completion of every preview form beyond the Login A password toggle
- Restyling of the two-factor, recovery, password-confirmation and password-recovery screens, which waits for a selected login design
- Measured contrast of text sitting on photographs
- OWASP ZAP
- HTTPS and a production PHP version
- Manual penetration testing beyond the automated and browser checks recorded here

## Status

M004.2 is ready for visual review. The owner chooses the login and dashboard designs. Until that choice, the official sign-in page and dashboard stay as they are.
