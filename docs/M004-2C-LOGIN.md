# M004.2C: Royal Luxury Authentication Design

2 January 2027. Status: ready for the owner's implementation review. Not approved.

Official login: [http://thulika.localhost/login](http://thulika.localhost/login)

## What changed

Login A+ replaces Login Design A on every existing authentication screen:

- Administrator sign-in
- Forgot password
- Reset password
- Two-factor challenge
- Two-factor setup
- Password confirmation
- Failed sign-in

The customer Design A homepage, the official dashboard and InfinityFree were not changed. M005 was not started. Local dashboard previews are not part of this change.

## Reference

The owner supplied the Login A+ reference after the first implementation pass. That artwork is stored as `docs/m004-2c-login/login-reference.jpg`. The live screens follow that split layout, hamper photograph, branding, Welcome Back form and security footer.

The complete login screenshot is not used as a page background. Official logos, the tagline and the form are rendered as HTML.

Remember me stays unchecked by default. The reference artwork shows it checked; the live form does not.

## Photograph

The left panel is a separate local photograph, `auth-royal`. It is a crop of the left half of the owner reference, with the original logo and tagline inpainted so the official branding can sit on top. Flowers, the leaf, the burgundy gift box, champagne-gold ribbon, wicker hamper, candle and Thulika gift tag remain in the photograph. Responsive AVIF, WebP and JPEG versions are built by `composer images`.

## Screenshots

| File | Width |
| --- | --- |
| `docs/m004-2c-login/login-1440.png` | Desktop |
| `docs/m004-2c-login/login-768.png` | Tablet |
| `docs/m004-2c-login/login-375.png` | Mobile |
| `docs/m004-2c-login/reference-comparison.png` | Owner reference beside the completed login |
| `docs/m004-2c-login/forgot-password-1440.png` | Recovery |
| `docs/m004-2c-login/login-error-1440.png` | Failed sign-in |

Overflow was 0 at 320, 375, 390, 768, 1024, 1440 and 1920. axe-core reported 0 violations on the login page.

## Checks

- `composer check`: 144 tests, 2890 assertions
- `composer security`: 35 tests, 187 assertions

- Registration remains closed: `/register` returns 404
- Remember me stays unchecked by default
- Password visibility toggle works
- Failed sign-in keeps a generic message

See `M004-2C-SECURITY-REPORT.md`.
