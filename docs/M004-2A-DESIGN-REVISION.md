# M004.2A: Design revision

2 January 2027. Login Design A is the official authentication design. Dashboard Designs D to G are ready for visual review. **No dashboard has been selected. M004.1, M004.2 and M004.2A remain unapproved.** M005 has not started.

The current administration dashboard remains in use until a replacement is approved. Design A, the customer homepage, was not modified. InfinityFree was not modified.

## Official authentication

Login Design A, Luxury Split Screen, is now used by:

- Administrator sign-in
- Two-factor challenge, including recovery-code authentication
- Two-factor setup
- Password confirmation
- Password recovery and password reset

These screens keep Fortify, CSRF protection, login and two-factor rate limits, mandatory administrator two-factor authentication, password confirmation and secure logout.

| Screen | Address |
| --- | --- |
| Sign in | [http://thulika.localhost/login](http://thulika.localhost/login) |
| Password recovery | [http://thulika.localhost/forgot-password](http://thulika.localhost/forgot-password) |
| Two-factor setup | [http://thulika.localhost/admin/two-factor](http://thulika.localhost/admin/two-factor) |

Login Designs B and C were removed from the active comparison.

## Dashboard previews

The official dashboard is still [http://thulika.localhost/admin](http://thulika.localhost/admin). Dashboard Designs A, B and C were rejected and removed from the active comparison.

| Preview | Address |
| --- | --- |
| Comparison | [http://thulika.localhost/dev/m004-2](http://thulika.localhost/dev/m004-2) |
| Dashboard D, Premium Business Command Centre | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-d](http://thulika.localhost/dev/m004-2/dashboard/dashboard-d) |
| Dashboard E, Luxury Editorial Dashboard | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-e](http://thulika.localhost/dev/m004-2/dashboard/dashboard-e) |
| Dashboard F, Modern Bento Dashboard | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-f](http://thulika.localhost/dev/m004-2/dashboard/dashboard-f) |
| Dashboard G, Advanced Enterprise Dashboard | [http://thulika.localhost/dev/m004-2/dashboard/dashboard-g](http://thulika.localhost/dev/m004-2/dashboard/dashboard-g) |

Dashboard previews require administrator sign-in and confirmed two-factor authentication. They keep the approved sidebar and top navigation. Figures come from the local catalogue. Sales and revenue statistics are not shown.

## Screenshots

Taken in Google Chrome on `http://thulika.localhost`. Dashboard captures used a disposable preview administrator, later removed. No passwords, QR codes or recovery codes appear.

| View | Desktop | Tablet | Mobile |
| --- | --- | --- | --- |
| Official sign-in | `docs/m004-2a-designs/login-1440.png` | `docs/m004-2a-designs/login-768.png` | `docs/m004-2a-designs/login-375.png` |
| Comparison | `docs/m004-2a-designs/compare-1440.png` | `docs/m004-2a-designs/compare-768.png` | `docs/m004-2a-designs/compare-375.png` |
| Dashboard D | `docs/m004-2a-designs/dashboard-d-1440.png` | `docs/m004-2a-designs/dashboard-d-768.png` | `docs/m004-2a-designs/dashboard-d-375.png` |
| Dashboard E | `docs/m004-2a-designs/dashboard-e-1440.png` | `docs/m004-2a-designs/dashboard-e-768.png` | `docs/m004-2a-designs/dashboard-e-375.png` |
| Dashboard F | `docs/m004-2a-designs/dashboard-f-1440.png` | `docs/m004-2a-designs/dashboard-f-768.png` | `docs/m004-2a-designs/dashboard-f-375.png` |
| Dashboard G | `docs/m004-2a-designs/dashboard-g-1440.png` | `docs/m004-2a-designs/dashboard-g-768.png` | `docs/m004-2a-designs/dashboard-g-375.png` |
| Official dashboard | `docs/m004-2a-designs/official-dashboard-1440.png` | | |
| Design A homepage | `docs/m004-2a-designs/official-home-1440.png` | | |

The measurement record is `docs/m004-2a-designs/report.json`.

## Verification

Overflow at 320, 375, 390, 768, 1024, 1440 and 1920 pixels: **0 page-level failures** after the Dashboard G mobile wrap fix.

axe-core colour-contrast violations: **0** on the official sign-in, comparison and Dashboards D to G. Login and password-recovery photograph overlays remain incomplete, as on earlier Design A captures.

The official password toggle received focus, revealed the password and set `aria-pressed` to true. Reduced-motion emulation matched on the sign-in page.

`composer check`: 143 tests, 2871 assertions.  
`composer security`: 35 tests, 187 assertions.

Local performance, Laravel HTTP kernel, PHP 8.2.37:

| Address | Queries | Time |
| --- | --- | --- |
| `/login` | 0 | 4.9 ms |
| `/forgot-password` | 0 | 2.1 ms |
| `/dev/m004-2` | 0 | 3.7 ms |
| Official `/admin` | 14 | 18.0 ms |
| Each dashboard preview | 33 | 18.3–21.7 ms |

## Remaining untested items

- Windows browsers
- Screen-reader review
- Keyboard-only completion of every authentication form beyond the password toggle
- Two-factor setup screenshots, omitted so QR and recovery codes stay private
- Measured contrast of text sitting on photographs
- OWASP ZAP
- HTTPS and a production PHP version

Please choose Dashboard D, E, F or G, or request another revision. The official dashboard stays unchanged until that approval.
