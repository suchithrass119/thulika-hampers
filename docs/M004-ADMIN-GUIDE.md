# Administrator Guide

2 January 2027. Local development only. M004 and M004.1 are ready for review and are not approved.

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
- Administration: [http://thulika.localhost/admin](http://thulika.localhost/admin)
- Account settings and password change: Administration → Account settings
- Two-factor status: Administration → Account security
- Sign out from the profile menu in the top bar

Failed sign-in is rate limited. The form does not say whether an email exists.

## Dashboard

The dashboard shows catalogue counts, demonstration-data labelling, quick actions, recently added products and recent catalogue activity. It does not show revenue or orders.

## Products

Administrators can add, view, edit, archive and restore products.

The form covers:

- Name, slug, SKU, short description, detailed description and status
- Categories, occasions, collections, featured and customizable flags
- Regular price and optional discounted price in rupees
- Stock, made-to-order and availability
- Display order
- Photographs after the product has been saved

The server stores money as integer paise. It rejects negative prices, negative stock, duplicate SKUs and a discount that is not lower than the regular price.

New products start as drafts unless another status is chosen. Only active products appear in the shop. Restore returns an archived product to draft.

## Categories

Administrators can:

- Add a category or subcategory
- Edit the name, slug, description, parent, order and status
- Upload a JPEG, PNG or WebP photograph
- Search and filter the list
- See product counts
- Archive or restore a category

A category cannot be its own parent or sit under one of its children. A category with products or subcategories cannot be archived until those items are moved.

## Occasions

Administrators can create occasions such as Birthday or a new occasion of their own. The list is stored in the database. Administrators can edit, image, order, activate, archive, restore, search, view assigned products and assign products. Inactive or archived occasions do not appear on the public homepage.

## Collections

Administrators can create curated collections, upload an image, set order and status, assign products, search and archive. Collections are editorial groups. They are not sales rankings.

## Inventory

Open Inventory to see SKU, stock and availability. Open a row to adjust stock. A reason is required. Negative quantities are refused. History shows the date, change, balance, reason and administrator.

## Images

Uploads must be JPEG, PNG or WebP photographs, at most 2 MB, and at most 4000 pixels on each side. SVG, PHP and other non-image files are rejected. The application re-encodes the file as JPEG, writes a random name, stores it outside `public/`, and serves it through `/media/{id}/{thumb|card|full}`.

## Demonstration data

```bash
php artisan db:seed
```

This loads sample categories, occasions, collections and marked sample products in local development. Do not treat them as live stock. Everyday occasion and collection changes should be made in administration, not by reseeding.

## What this administration does not yet include

Orders, payments, delivery, customer accounts, enquiries, coupons, homepage banners, reports, user management, extra product variants and full customization. Those modules stay hidden until they are implemented.
