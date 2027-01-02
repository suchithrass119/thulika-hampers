# M004: Database Design

2 January 2027. Catalogue tables for local development. Money is stored as integer paise. Floating-point arithmetic is not used. M004.1 added an additive migration only.

The earlier project plan placed catalogue tables in a later milestone. The owner's M004 brief required the schema now. This document describes what was built.

## Conventions

- MySQL 8, InnoDB, `utf8mb4`
- Prices in `price_paise` and `compare_at_paise`
- Public product and image identifiers are ULIDs
- SKUs and slugs are unique
- `status`, prices, stock and roles are not mass assignable
- Related writes use transactions
- Foreign keys restrict deletes where products or children still exist

## Tables

| Table | Purpose |
| --- | --- |
| `users` | Adds `role` and `is_active`. Fortify two-factor columns are also present. |
| `categories` | Name, slug, description, parent, image, order, status |
| `occasions` | Public occasion navigation. M004.1 added `status`. |
| `collections` | Curated homepage groups, including bestsellers. M004.1 added `status`. |
| `products` | Public ULID, slug, text, status, featured, customizable, demo flag, order |
| `product_variants` | Default SKU, prices, stock. Ready for later variants. |
| `product_images` | Private file paths for product, category, occasion or collection photographs |
| `category_product` | Product-category links |
| `occasion_product` | Product-occasion links |
| `collection_product` | Product-collection links |
| `stock_movements` | Stock ledger, prepared for later inventory work |
| `audit_logs` | Administrator catalogue changes |

## Relationships

```mermaid
erDiagram
    CATEGORIES ||--o{ CATEGORIES : parent
    CATEGORIES ||--o{ CATEGORY_PRODUCT : contains
    PRODUCTS ||--o{ CATEGORY_PRODUCT : belongs
    PRODUCTS ||--o{ PRODUCT_VARIANTS : has
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    CATEGORIES ||--o{ PRODUCT_IMAGES : has
    OCCASIONS ||--o{ OCCASION_PRODUCT : contains
    PRODUCTS ||--o{ OCCASION_PRODUCT : belongs
    OCCASIONS ||--o{ PRODUCT_IMAGES : has
    COLLECTIONS ||--o{ COLLECTION_PRODUCT : contains
    PRODUCTS ||--o{ COLLECTION_PRODUCT : belongs
    COLLECTIONS ||--o{ PRODUCT_IMAGES : has
    PRODUCT_VARIANTS ||--o{ STOCK_MOVEMENTS : records
    USERS ||--o{ AUDIT_LOGS : writes
```

## Product status and availability

Products are `draft`, `active` or `archived`. Only `active` products are public.

Availability is derived from the default variant:

- Ready to send
- Only a few left
- Made to order
- Sold out

Stock cannot be negative. Database columns for stock and prices are unsigned.

## M004.1 additive change

Migration: `database/migrations/2027_01_02_130000_add_catalogue_admin_status_and_images.php`

- Adds `status` to `occasions` and `collections`, default `active`
- Copies inactive rows to `disabled`
- Adds nullable `occasion_id` and `collection_id` to `product_images`, with restrict-on-delete foreign keys
- Adds supporting indexes

`is_active` remains and is kept in step with `status`. Public pages still require an active status.

This migration does not drop tables or delete catalogue rows.

## Prepared, not finished

The schema can later add more variants, customization, orders and fuller inventory tracking. Those modules are not implemented in M004.1. Price and stock already live on `product_variants`, matching `docs/DATABASE.md`. Inventory administration writes `stock_movements`.

## Migration procedure

On the local development database only:

```bash
php artisan migrate
php artisan db:seed
```

Do not run `migrate:fresh`, `migrate:reset` or `db:wipe` against an existing database.

The development and test databases stay separate. Tests use `thulika_test`.

After pulling M004.1, run `php artisan migrate` and `npm run build`. Seeding is optional and remains local only.

## Rollback

1. Take a database backup first. See `BACKUP-RESTORE.md`.
2. To reverse only the M004.1 columns on a local copy:

```bash
php artisan migrate:rollback --step=1
```

That removes `occasions.status`, `collections.status` and the occasion and collection image foreign keys. Occasion and collection rows stay. Uploaded occasion or collection files are not deleted by the migration.

3. If M004 itself must be reversed on a local copy, roll back the M004 batch after M004.1:

```bash
php artisan migrate:rollback --step=1
```

That removes the catalogue tables and the user role columns from that batch. It deletes catalogue data. Uploaded files in `storage/app/private/catalogue` are not removed by the migration. Delete those files only after confirming they are demonstration uploads.

Do not roll back a shared or production database without the owner's approval.
