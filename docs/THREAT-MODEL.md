# Threat Model

Reviewed at the end of every milestone. Last review: M004.2D, 2 January 2027. Most threats below concern features that do not exist yet; they are listed so the design accounts for them.

## What we protect

| Asset | Why it matters |
| --- | --- |
| Customer and recipient details | Privacy, trust. Recipients never agreed to anything themselves. |
| Orders, prices, stock, coupons | Direct financial loss |
| Payment confirmations | Goods sent without payment |
| Admin accounts | Control of the whole shop |
| Credentials, app key, backups | Compromise of everything above |
| Brand and content | Defacement, phishing |

## Who might attack

| Actor | Aim |
| --- | --- |
| Automated scanners | Known flaws, exposed files, weak logins |
| Dishonest customer | Free goods, coupon abuse, other people's orders |
| Account thief | Reused passwords |
| Competitor or prankster | Stock hoarding, spam enquiries, fake reviews |
| Staff member exceeding their role | Price, refund or data access |
| Compromised package | Code running in build or production |

## Trust boundaries

```mermaid
flowchart LR
    B[Browser: untrusted] -->|HTTPS| W[Web server: public folder only]
    W --> A[Laravel application]
    A --> D[(MySQL: restricted account)]
    A --> P[Private storage]
    A --> M[Mail server]
    S[Admin browser: untrusted until checked] -->|HTTPS, two-factor, role| W
    R[Package registries] -->|lock files, audits| A
```

Everything from any browser is untrusted, including admin browsers, hidden fields, cookies and prices.

## Main threats and responses

| Threat | Response | Milestone |
| --- | --- | --- |
| Poisoned links from a fake Host header | Trusted host check | M001, in place |
| Script injected through reviews, gift messages, names, admin text | Escaping, CSP, no rich text | CSP in place; tests from M005 |
| Developer page reachable in production | Not registered outside `local` and `testing`, second check in middleware, tests. Covers the comparison and preview pages too. | M002, M002.1 and M004.2, in place |
| Catalogue figures or administrator identity leaking from a dashboard preview | Dashboard previews require local environment, administrator sign-in, confirmed two-factor authentication and the product view policy. Official authentication screens remain the public local login. | M004.2A, in place |
| Authentication screens leaking credentials or weakening existing controls | Login A+ is a visual redesign only. Fortify, two-factor authentication, CSRF, rate limits and registration restrictions remain. Screenshots omit secrets. | M004.2C, in place |
| Catalogue search or dashboard figures leaking to a guest or customer | `/admin` and `/admin/search` require administrator authentication, confirmed two-factor authentication and catalogue policies. Search input is validated and escaped. Rejected dashboard preview routes are no longer registered. | M004.2D, in place |
| Static demonstration leaking local paths or secrets | Export rewrites local URLs, copies only public assets, and refuses PHP, `.env`, Git metadata and localhost references. | M002.4 and M003 |
| Sample catalogue shown as a live shop | Visible sample marker. Mock homepage source refuses production. Production `/` shows a closed page. | M003 |
| FTP password stored or sent in clear text | Deploy scripts ask for the password with hidden local input, keep it out of Git, and require explicit FTPS. Plain FTP is refused. | M002.4 |
| Full Laravel files placed in InfinityFree `htdocs` | Marked unsuitable. The static demonstration is used instead, so `.env` and application code stay off that host. | M002.4 |
| Active content in SVG files | Our own files only, shown as images, tested for scripts and links; SVG uploads refused | M002, in place; uploads in M006 |
| Clickjacking | Framing denied | M001, in place |
| SQL injection in search, filters, sorting | Bindings, allowlists, tests | M004 and M004.1, in place for the catalogue |
| Password guessing, account discovery | Throttling, identical responses, two-factor for admins | M004, in place for administrators |
| Reading another customer's order (IDOR) | Owner-scoped queries, policies, tests | M005, M009 |
| Guessing guest orders | Order number plus contact match, rate limit, random numbers | M009 |
| Staff raising their own role | Role not mass assignable, owner-only change, audit | M005, M010 |
| Harmful upload or decompression bomb | Limits before decoding, re-encoding, no execution | M004 and M004.1, in place for catalogue photographs |
| Changed prices or negative quantities | Server calculation, validation | M004 and M004.1, in place for catalogue prices and stock |
| Overselling, coupon or slot races | Row locks, concurrency tests | M009 |
| Double orders | Idempotency key | M009 |
| Fake payment proof | Staff check the bank record; screenshots never count | M009 |
| Stock hoarding through carts | Carts do not reserve stock | M008 |
| Cash on delivery abuse | Phone confirmation, order limits (to be decided) | M009 |
| Spam enquiries and reviews | Rate limits, verified buyers only | M010 |
| Unsafe managed links and redirects | URL scheme allowlist, no redirects from input | M006 |
| CSV formula injection | Cell escaping | M011 |
| Compromised dependency | Lock files, audits, install scripts off | M001, in place |
| Data loss | Encrypted, tested backups | M012 |

SSRF: no feature fetches a user-supplied URL. Any future one needs review first.
