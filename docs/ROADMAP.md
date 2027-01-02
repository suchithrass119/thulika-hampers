# Thulika Hampers: Development Roadmap

Status: **approved on 29 December 2026** (revision 2). Current state is in `PROGRESS.md`.

A milestone is done when its criteria pass, the automated checks pass, and any pages have been viewed in a browser at phone and desktop widths. Each ends with a Git commit and a report of what was tested and what was not. The next milestone starts only after your approval.

**Security gate:** every milestone also ends with the ten-point review in `SECURITY-CHECKLIST.md`. Open Critical or High findings block it. Medium findings need documented remediation or your acceptance. The security tests for each milestone are listed in `SECURITY-TEST-PLAN.md` and are part of its acceptance criteria.

M003 used clearly marked mock data. M004 replaced the official homepage products with marked database sample data. The rules are in `ARCHITECTURE.md`, section 5.

## M001: Project foundation

Laravel 12, Git, Vite, Tailwind, module structure, `setup.sh`, `.env.example`, README, lock files, progress log.

- Composer resolves for PHP 8.2.37 with no platform bypass.
- `setup.sh` needs no sudo, keeps an existing `.env`, and can be run twice safely.
- A fresh clone starts after `setup.sh`.
- Tests, Pint and Larastan pass. No secrets are in Git.
- Security rule, security documents, headers, trusted host and session hardening are in place.

## M002: Premium brand design system

Three visual directions and three provisional logos to choose from. Colours, type, spacing, core `ui` components, ribbon, image reveal, product hover, placeholder photographs.

- A local-only style page shows every component and state.
- Text meets AA contrast. Every control works by keyboard with visible focus.
- Reduced motion shows the final state immediately.
- Everything works under the Content Security Policy, with no inline scripts or styles.
- Font and script licenses are recorded.
- **You approve the look before pages are built on it.**

## M002.1: Additional design exploration

Three more concepts (D, E, F) as full homepage previews, and a comparison of all six. A, B and C are kept unchanged. Details in `M002-1-DESIGN-EXPLORATION.md`.

- **You choose one design before M003 starts.**

## M002.2: Persistent local development and cross-platform portability

Apache serves `http://thulika.localhost` from `public/` only. Setup scripts, Apache templates and documentation cover Ubuntu and Windows. Design concepts stay unchanged.

- The site works without `php artisan serve` and without `npm run dev`.
- System Apache changes wait for the owner's approval.
- **Status: APPROVED FOR LOCAL DEVELOPMENT — PENDING PLATFORM AND ENVIRONMENT VERIFICATION.**
- Reboot, Windows XAMPP, Laragon, WSL2, another-device isolation and SF-011 remain pending or open.
- **M003 still waits for the design choice.**

## M002.4: Zero-cost public demonstration

A static export of the current design previews, intended for InfinityFree at `https://thulikahampers.gt.tc` if approved. Full Laravel deployment on that host is unsuitable. Details in `M002-4-FREE-HOSTING.md`.

- No design is chosen.
- M003 still waits for the design choice.
- Upload was approved. The public demonstration is not live yet, because outbound FTP from the current machine timed out.

## M003: Production homepage

Design A is the approved visual direction. The official homepage lives at `/` on the local site.

- Sample products and prices stay marked until the catalogue is approved.
- Production refuses mock homepage data.
- Designs B–F stay available as local previews.
- **Status: APPROVED FOR LOCAL DEVELOPMENT** on 2 January 2027.
- Design A is the official visual foundation for all later customer-facing modules. The approved design must not change without the owner's permission.
- Outstanding limitations remain: SF-010, production PHP compatibility, Windows verification, placeholder images and sample product data. See `M003-APPROVAL.md`.

## M004: Dynamic product catalogue and category management

The owner's M004 brief required the catalogue database, a minimal secure admin, the Design A shop, and database homepage content. That work is implemented for local review. Customization, checkout and a full dashboard remain later work.

- Uses the approved Design A homepage as the visual foundation. The approved design must not change without the owner's permission.
- **Status: ready for the owner's review. Not approved.**
- **M005 waits for M004 approval.**

## M004.1: Professional admin panel, catalogue completion and security verification

The owner's M004.1 brief required the approved burgundy administration design, completed catalogue administration, and a further security review. That work is implemented for local review.

- Official administration design: Burgundy Professional Administration.
- Customer-facing Design A remains unchanged.
- **Status: ready for the owner's review. Not approved.**
- **M005 waits for M004 approval. M004.1 does not start M005.**

## M004.2: Premium login and dashboard redesign

The owner asked for three login alternatives and three dashboard alternatives before any official screen is replaced.

- Official sign-in and dashboard stay unchanged until a design is selected.
- Previews are local only. Dashboard previews require administrator authentication and two-factor authentication.
- **Status: Login A approved in M004.2A. Original dashboard alternatives rejected.**
- **M004.2 does not start M005.**

## M004.2A: Design revision

Login Design A is the official authentication design. Four new dashboard alternatives await visual approval. The current dashboard remains in use until a replacement is chosen.

- **Status: waiting for dashboard approval. Not approved.**
- **M004.2A does not start M005.**

## M004.2C: Royal luxury authentication

Login A+ replaces Login Design A on the official authentication screens. The current dashboard remains in use until a replacement is chosen.

- **Status: waiting for implementation approval. Not approved.**
- **M004.2C does not start M005.**

## M004.2D: Royal Luxury Business Suite

Dashboard K is the official administration dashboard. Previous dashboard alternatives A to J are rejected. Figures come from the live catalogue. Sales, revenue and customer statistics wait for those modules.

- **Status: ready for the owner's review. Not approved.**
- **M004.2D does not start M005.**

## M005: Database and authentication

The original plan placed all catalogue tables and sign-in here. M004 already added the catalogue schema and a minimal administrator sign-in. Remaining M005 work is customer accounts and the rest of the authentication design, after M004 approval.

- Migrations run forward and back on an empty MySQL database.
- Tests cover each role against admin access, and login throttling.
- The owner account is created by an interactive command.

## M006: Dynamic catalogue and admin

Storefront connected to the database. Admin for products, variants, media, categories, collections, stock, homepage sections, banners, promotional text, contact details and store settings.

- The owner can change every item listed above without touching code.
- Mock sources are removed from the storefront pages.
- Every stock change has a ledger row, and the ledger matches stock on hand.
- Listing pages have no N+1 queries. Unsafe uploads are rejected. Both are tested.

## M007: Custom hamper builder

Box, items, wrapping, ribbon, message, live preview, gift-box opening, bespoke requests.

- Capacity and stock rules are enforced on the server, not only in the browser.
- The preview reflects every choice, including ribbon colour.
- Usable by keyboard and on a phone.

## M008: Cart and wishlist

Live bag drawer, cart page, gift options, add-ons, guest cart merge, wishlist, abandoned cart identification.

- Merging a guest cart at login never loses or duplicates items.
- Price changes and out-of-stock items are shown clearly.
- Abandoned carts are listed correctly in tests with controlled time.

## M009: Checkout and orders

Guest and account checkout, delivery quotes, scheduled dates and slots, coupons, order placement, emails, tracking, admin order handling.

- Two simultaneous orders for the last item produce exactly one order.
- Submitting twice creates one order. Coupon and slot limits hold under concurrent use.
- Preparation time, transit days, cut-off and closures all affect the earliest date, and are tested.
- Only allowed status changes are possible. Cancelling restores stock.
- Guests can track only with matching details.

## M010: Business management

Customers, coupons, reviews, hamper requests, corporate gifting, contact and about pages, WhatsApp enquiries, delivery settings, store closure, audit log.

- Reviews appear only after approval, and only from buyers.
- A closure stops checkout and shows the owner's message.
- Staff cannot reach manager-only screens, checked by tests.
- WhatsApp links open with the right number and product.

## M011: Reports and analytics

Sales, products, collections, coupons, stock, abandoned carts, CSV export. All from our own database, with no tracking service.

- Totals match hand-checked fixture data.
- Exports are safe against spreadsheet formula injection.

## M012: Testing and deployment

Full regression, SEO, accessibility, performance, security assessment, backup, deployment guide.

- **Release gate:** every item in the release section of `SECURITY-CHECKLIST.md` is complete, with evidence. This includes supported PHP and Laravel versions, an ASVS Level 2 review, an authorized staging scan, manual access-control and business-logic testing, verified HTTPS, a restored backup and a final security report.
- All Critical and High findings are resolved. Others are resolved or accepted in writing.
- Lighthouse mobile on home, listing and product pages: 90+ performance, 95+ accessibility and SEO, on a production build.
- A clean install is tested on a second Ubuntu machine.

## M013: Investigate full Laravel and MySQL on InfinityFree

Future investigation only. Not started. Deferred on 2 January 2027 at the owner's request.

Investigate whether a full Laravel and MySQL application can be demonstrated on InfinityFree, subject to strict security verification.

- Do not begin this investigation until the owner asks.
- A demonstration must not weaken the security rule, expose `.env`, source or credentials, or treat free hosting as a production shop.
- Current known constraint: InfinityFree serves `htdocs` and cannot be limited to Laravel's `public/` folder. The investigation must test that constraint rather than bypass it.
- M012 still requires hosting that can meet the release gate for a real public shop.

## Needed from you

| By | What |
| --- | --- |
| M002 | Logo files, if they exist |
| M005 | The two MySQL databases and user, from `INSTALLATION.md` |
| M006 | Product photography, contact details, WhatsApp number |
| M009 | Payment methods, delivery areas and fees, slots, GST treatment, data retention periods, a mailbox for order emails |
| M010 | About text and policies |
| M012 | Hosting with a supported PHP version, domain, security contact address |
