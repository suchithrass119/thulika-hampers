# M004: Product Catalogue

2 January 2027. **Ready for the owner's visual and functional review.** M004 is not approved. M005 has not started.

Design A remains the official customer-facing design. Earlier files call it Timeless Luxury. The owner called it Timeless Elegance. The approved homepage layout was kept. The shop is a new Design A page.

## Local addresses

| Page | Address |
| --- | --- |
| Homepage | [http://thulika.localhost/](http://thulika.localhost/) |
| Shop | [http://thulika.localhost/shop](http://thulika.localhost/shop) |
| Administrator sign in | [http://thulika.localhost/login](http://thulika.localhost/login) |
| Catalogue admin | [http://thulika.localhost/admin](http://thulika.localhost/admin) |

These pages are local and testing only. Production returns 404 for the shop, media, login and admin, and a closed homepage.

## What M004 adds

- Catalogue tables for categories, products, images, occasions, collections, inventory and audit logs
- A minimal administrator sign-in with two-factor authentication
- Category and product management, including image upload
- A Design A shop with search, filters, sorting and pagination
- Homepage featured hampers, bestsellers, occasions and collections read from the database
- Development-only sample data, clearly marked

Checkout, customer accounts, product variants beyond the default SKU, and full customization are not part of this milestone.

## Shop

The shop lists only active products. Draft and archived products return 404 on public URLs and do not appear in search.

Customers can:

- Browse a product grid with sample badges, prices and availability
- Filter by category, occasion, price and availability
- Search names and descriptions
- Sort by newest, price or name
- Open a product page
- Use a filter drawer below 1024px

Empty searches show “No gifts match”. Sample products stay marked.

## Homepage

The homepage still uses the approved Design A layout. Product cards, occasion cards and collection sections now come from the database.

- Featured hampers are active products marked featured.
- Bestsellers come from the curated `bestsellers` collection. They are not sales figures.
- Empty catalogues show empty states.
- Sample data keeps the sample-data bar.

## Demonstration data

`php artisan db:seed` loads sample categories, occasions, collections and four sample hampers in local and testing only. Production refuses the seeder.

Sample categories: Birthday, Anniversary, Wedding, Baby, Corporate, Festive, Personalized, Luxury, Chocolate, Custom hampers.

Every sample product is marked as demonstration data. It is not live inventory.

## Related documents

- [Database design](M004-DATABASE-DESIGN.md)
- [Administrator guide](M004-ADMIN-GUIDE.md)
- [Security report](M004-SECURITY-REPORT.md)
- [Visual review](M004-VISUAL-REVIEW.md)
