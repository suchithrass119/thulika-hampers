# M003: Approval

2 January 2027. **Status: APPROVED FOR LOCAL DEVELOPMENT.**

The owner visually approved the official Design A homepage. Design A remains the official visual foundation for every later customer-facing module. The approved design must not change without the owner's permission.

Earlier design files call this direction **Timeless Luxury**. The owner's approval message called it **Timeless Elegance**.

M004 was later implemented for local review. That work does not change this M003 approval.

## What is approved

- The official Design A homepage at [http://thulika.localhost/](http://thulika.localhost/)
- Design A as the visual foundation for later customer-facing pages
- Local development of that homepage only

This approval does not authorise a public shop, checkout, payment, search-engine indexing, or a change to the approved homepage design.

## Outstanding limitations

These items are not passed:

| Item | Status |
| --- | --- |
| SF-010: PHP 8.2 security support ended 31 December 2026; Laravel 12 support ends 24 February 2027 | Open. Release blocker for a public shop. PHP 8.2 stays local-development only. |
| Production PHP and Laravel compatibility | Not verified. The homepage has not been run on a security-supported production PHP version. |
| Windows verification of the homepage | Not tested in XAMPP, Laragon or Windows browsers. |
| Placeholder photographs | Public-domain placeholders, not Thulika products. `occasion-baby` is only 441px wide. |
| Sample product data | Featured hampers, bestsellers, prices and availability are samples and stay marked until the catalogue is approved. |
| Contact, social, reviews and delivery details | Placeholders. No real contact details or customer claims were invented. |
| Production storefront | Production still refuses sample homepage data and shows a closed page. |
| Search-engine indexing | Blocked. `robots.txt` disallows crawlers and the homepage is `noindex, nofollow`. |
| SF-011 and SF-012 | Still open. Outside this project. |
| Public host work | Deferred. InfinityFree is not part of this approval. |

See `M003-PRODUCTION-HOMEPAGE.md`, `M003-VISUAL-REVIEW.md`, `M003-SECURITY-REPORT.md` and `SECURITY-FINDINGS.md`.

## Design rule for later modules

Later customer-facing modules must keep the approved Design A look: ivory paper, deep burgundy, Playfair Display, Manrope, the Brush logo, and the Design A hero, navigation and product-card language. Designs B–F stay as local previews only.

A design change needs the owner's permission first.

## Future investigation, deferred

A later milestone will investigate whether full Laravel and MySQL can be demonstrated on InfinityFree. That investigation is **not started**. It is subject to strict security verification. Current project rules still require that only `public/` is exposed, that `.env` stays outside the web root, and that a real shop uses a security-supported PHP version.

InfinityFree work is deferred at the owner's request on 2 January 2027. The public A–F demonstration was left unchanged.

## Cost and security

This approval adds no paid service, API, font or subscription. Maximum security remains mandatory. Passing local review does not mean the application is secure for public use.
