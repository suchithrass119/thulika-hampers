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

## Reference note

The file attached with the M004.2C request is a product-management administration mockup, not a login screen. It is stored as `docs/m004-2c-login/provided-attachment.png`. The login was built from the written Login A+ specification: split layout, royal colour tokens, Welcome Back form, and the listed authentication screens.

The attached file was not used as a page background.

## Photograph

The left panel is a separate local photograph, `auth-royal`, made from the approved `hero` JPEG: portrait crop, colour grade, responsive AVIF, WebP and JPEG. It is not the complete login screenshot. The available approved photographs do not include a wicker hamper, burgundy gift box with champagne-gold satin ribbon, candle and flowers in one studio scene.

## Screenshots

| File | Width |
| --- | --- |
| `docs/m004-2c-login/login-1440.png` | Desktop |
| `docs/m004-2c-login/login-768.png` | Tablet |
| `docs/m004-2c-login/login-375.png` | Mobile |
| `docs/m004-2c-login/reference-comparison.png` | Attachment beside the completed login |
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
