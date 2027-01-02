# M004: Administrator Guide

2 January 2027. Local development only.

## Create the first administrator

Public registration is closed. There is no default password.

```bash
php artisan thulika:create-admin
```

The command asks for a name, email and password. The password is hidden while typed. It must be at least 12 characters and include mixed case, a number and a symbol. The command runs only when `APP_ENV` is `local` or `testing`.

Then:

1. Open [http://thulika.localhost/login](http://thulika.localhost/login)
2. Sign in
3. Confirm the password if asked
4. Start two-factor authentication
5. Scan the QR code with an authenticator app
6. Confirm a current code
7. Store the recovery codes somewhere private. They are not written to Git.

Catalogue pages stay closed until two-factor authentication is confirmed.

## Sign in and sign out

- Sign in: [http://thulika.localhost/login](http://thulika.localhost/login)
- Admin: [http://thulika.localhost/admin](http://thulika.localhost/admin)
- Sign out from the admin header

Failed sign-in is rate limited. The form does not say whether an email exists.

## Categories

Administrators can:

- Add a category or subcategory
- Edit the name, slug, description, parent, order and status
- Upload a JPEG, PNG or WebP photograph
- Disable a category
- Archive a category

A category cannot be its own parent or sit under one of its children. A category with products or subcategories cannot be archived until those items are moved.

## Products

Administrators can add, view, edit and archive products. The form covers:

- Name, slug, summary and description
- SKU, selling price, optional higher regular price, and stock
- Draft, active or archived status
- Featured, customizable, demonstration and made-to-order flags
- Categories, occasions and collections
- Display order
- Multiple photographs

The server rejects negative prices, negative stock, duplicate SKUs and a regular price that is not higher than the selling price. Totals are not taken from the browser.

New products start as drafts unless the administrator chooses another status. Only active products appear in the shop.

## Images

Uploads must be JPEG, PNG or WebP photographs, at most 2 MB, and at most 4000 pixels on each side. SVG, PHP and other non-image files are rejected. The application re-encodes the file as JPEG, writes a random name, stores it outside `public/`, and serves it through `/media/{id}/{thumb|card|full}`.

The web server account must be able to read `storage/app/private/catalogue`. On this Ubuntu host that directory is group-readable by `www-data` and is not inside the public web root.

## Demonstration data

```bash
php artisan db:seed
```

This loads sample categories and marked sample products in local development. Do not treat them as live stock.

## What this admin does not yet include

Orders, checkout, customer accounts, extra product variants, a full dashboard, and occasion or collection editors. Those belong to later milestones.
