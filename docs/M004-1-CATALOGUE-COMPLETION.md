# M004.1: Catalogue Completion

2 January 2027. Ready for the owner's review. **M004.1 is not approved.**

This milestone completes the local catalogue administration that M004 started. It does not add checkout, customer accounts, extra product variants or customization.

## Local addresses

| Page | Address |
| --- | --- |
| Homepage | [http://thulika.localhost/](http://thulika.localhost/) |
| Shop | [http://thulika.localhost/shop](http://thulika.localhost/shop) |
| Administrator sign in | [http://thulika.localhost/login](http://thulika.localhost/login) |
| Administration | [http://thulika.localhost/admin](http://thulika.localhost/admin) |

These pages remain local and testing only.

## Dashboard

The dashboard shows real catalogue counts only:

- Total, active, draft and archived products
- Categories, occasions and collections
- In-stock, out-of-stock and low-stock products
- Recently added products
- Recent catalogue activity from the audit log

Quick actions open add-product, add-category, add-occasion, add-collection and inventory. Demonstration products are labelled. Revenue, orders, customers and sales figures are not shown.

## Products

Administrators can add, view, edit, archive and restore products. Restore returns a product to draft so it stays private until published again.

The form is grouped into basic information, classification, pricing, inventory and publication. Images are uploaded after the product exists. Administrators can upload several JPEG, PNG or WebP photographs, set display order, remove an image and provide alternative text.

Prices are entered in rupees and stored as integer paise. A discounted price must be lower than the regular price. Stock cannot be negative.

List filters cover category, occasion, collection, availability, status, search, sort and page size.

## Categories

Administrators can create categories and subcategories, edit details, upload an image, set order and status, search, filter and see product counts. A category cannot be its own parent or sit under one of its children. A category with products or children cannot be archived until those items are moved.

## Occasions

Occasion administration no longer depends on seeders for everyday work. Administrators can create, edit, image, order, activate, deactivate, archive, restore, search and assign products. Inactive or archived occasions stay off the public homepage and shop. Occasion names are not hardcoded in the interface.

## Collections

Collection administration supports curated groups such as bestsellers, new arrivals and seasonal edits. Collections are labelled as curated. The interface does not invent sales rankings or bestseller statistics. Inactive or archived collections stay private. Homepage and shop collection filters read the same records.

## Inventory

Inventory lists the default variant for each product: name, SKU, stock and availability. Low-stock and sold-out states use badges. An authorized administrator can set a new quantity with a reason and optional note. The change is written in a transaction with `lockForUpdate`, refused if it would go negative, recorded in `stock_movements`, and written to the audit log.

Purchasing, suppliers and warehouse management are not part of this milestone.

## Customer-facing effect

Design A homepage and shop appearance were kept. Administrator changes update the catalogue, featured products, prices, images, stock, categories, occasions, collections and search. Draft, inactive and archived records stay private. Customer registration, checkout and payment remain closed.

## Database

See `M004-DATABASE-DESIGN.md`. M004.1 adds an additive migration only. Existing records were preserved. No destructive migration was run.
