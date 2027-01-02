# Thulika Hampers: Database Design

Status: **approved with corrections on 29 December 2026** (revision 2). M004 built the catalogue, inventory ledger and audit tables for local development. Remaining tables stay later. MySQL 8, InnoDB, `utf8mb4`. See `M004-DATABASE-DESIGN.md`.

## Conventions

- Money is an unsigned integer in paise, in columns ending `_paise`. No floats.
- Every product has at least one variant. **Price and stock live only on variants.**
- Orders copy names, prices and addresses at purchase time, so later catalogue edits never change an old order.
- Products and variants are soft deleted. Orders are never deleted, but personal data in them is anonymised when its retention period ends (see `SECURITY.md`).
- `role`, prices, totals, statuses and stock are never mass assignable.
- Order numbers are random, not sequential, so they cannot be guessed.
- The application never connects as MySQL root. Production uses separate runtime, migration and backup accounts.
- All tables have `id` and timestamps unless noted.

## How the revision 2 requirements are met

| Requirement | Design | New table? |
| --- | --- | --- |
| Preparation time | `products.prep_days` | No |
| Packaging and wrapping | Products of kind `packaging` | No |
| Ribbon selection | Products of kind `ribbon`, one variant per colour, with `swatch_hex` | No |
| Gift add-ons | `products.is_add_on` on ordinary products | No |
| Scheduled delivery | `orders.delivery_date` plus `delivery_slots` | Yes, 1 |
| Image and video galleries | `product_media` replaces `product_images` | Replaces |
| Seasonal collections | `collections` replaces `occasions`. Occasion and seasonal are types. | Replaces |
| Homepage sections | `homepage_sections` | Yes, 1 |
| Abandoned carts | Activity and contact columns on `carts` | No |
| Store closure | `store_closures` replaces `delivery_blackout_dates`, plus settings | Replaces |

Result: two tables more than revision 1. Wrapping, ribbon and add-ons reuse variants, so pricing, stock and order history work for them with no extra logic.

## Relationships

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ WISHLIST_ITEMS : saves
    CATEGORIES ||--o{ CATEGORIES : parent
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS }o--o{ COLLECTIONS : "appears in"
    PRODUCTS ||--|{ PRODUCT_VARIANTS : has
    PRODUCTS ||--o{ PRODUCT_MEDIA : shows
    PRODUCTS ||--o{ PRODUCT_INCLUSIONS : lists
    PRODUCTS ||--o{ PERSONALIZATION_FIELDS : offers
    PRODUCTS ||--o{ REVIEWS : receives
    PRODUCT_VARIANTS ||--o{ STOCK_MOVEMENTS : logs
    PRODUCT_VARIANTS ||--o| HAMPER_BOXES : "may be a box"
    PRODUCT_VARIANTS ||--o| HAMPER_ITEMS : "may be a filler"
    COLLECTIONS ||--o{ HOMEPAGE_SECTIONS : "featured in"
    CARTS ||--o{ CART_ITEMS : holds
    CART_ITEMS ||--o{ CART_ITEMS : "contents and gift options"
    ORDERS ||--|{ ORDER_ITEMS : contains
    ORDER_ITEMS ||--o{ ORDER_ITEMS : "contents and gift options"
    ORDERS ||--|| ORDER_ADDRESSES : ships_to
    ORDERS ||--o{ PAYMENTS : has
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : logs
    DELIVERY_SLOTS ||--o{ ORDERS : schedules
    COUPONS ||--o{ COUPON_REDEMPTIONS : used
    DELIVERY_ZONES ||--o{ DELIVERY_PINCODE_RANGES : covers
```

## Tables

### People

| Table | Key columns |
| --- | --- |
| `users` | name, email (unique), phone, password, role, is_active, email_verified_at, two-factor columns |
| `addresses` | user_id, label, recipient_name, phone, line1, line2, city, state, pincode, is_default |

### Catalogue

| Table | Key columns |
| --- | --- |
| `categories` | parent_id, name, slug (unique), description, image_path, sort_order, is_active, seo_title, seo_description |
| `collections` | type (occasion, seasonal, editorial), name, slug (unique), tagline, story, image_path, starts_at, ends_at, sort_order, is_active, SEO columns |
| `collection_product` | collection_id, product_id, sort_order (primary key on the two ids) |
| `products` | category_id, kind (gift, hamper_box, packaging, ribbon), name, slug (unique), summary, story, search_keywords, status (draft, active, archived), is_listed, is_featured, is_add_on, allows_gift_options, prep_days, tax_rate_bp, SEO columns, deleted_at |
| `product_variants` | product_id, sku (unique), name, swatch_hex, price_paise, compare_at_paise, track_stock, stock_on_hand, low_stock_threshold, weight_grams, is_default, is_active, deleted_at |
| `product_media` | product_id, variant_id (nullable), type (image, video), path, poster_path, alt_text, width, height, sort_order |
| `product_inclusions` | product_id, name, detail, sort_order: the "what's inside" list |
| `personalization_fields` | product_id, label, type (text, textarea, date, select), options (JSON), max_length, is_required, surcharge_paise |

Notes:

- `is_listed` controls whether a product has its own catalogue page. Packaging and ribbons normally do not.
- One candle can be sold alone, offered as an add-on, and used as a hamper filler, with a single stock count.
- `track_stock = false` suits services such as hand wrapping.
- A seasonal collection appears and disappears by its dates.

### Inventory

| Table | Key columns |
| --- | --- |
| `stock_movements` | variant_id, quantity_change, balance_after, reason (order, cancellation, restock, adjustment), order_id, user_id, note |

### Hamper builder and enquiries

| Table | Key columns |
| --- | --- |
| `hamper_boxes` | variant_id (unique), capacity_units, min_items, sort_order |
| `hamper_items` | variant_id (unique), size_units, group_name, max_per_box, sort_order |
| `custom_hamper_requests` | reference (unique), user_id (nullable), contact details, collection_id (the occasion), budget_paise, needed_by, brief, status, admin_notes |
| `corporate_enquiries` | reference (unique), company, contact details, quantity, budget_paise, needed_by, brief, status, assigned_to, admin_notes |
| `contact_messages` | name, email, phone, subject, message, handled_at |

### Cart and wishlist

| Table | Key columns |
| --- | --- |
| `carts` | token (unique UUID), user_id (nullable, unique), coupon_id, email, phone, last_activity_at, checkout_started_at |
| `cart_items` | cart_id, parent_id, role (main, hamper_content, packaging, ribbon, add_on), variant_id, quantity, personalization (JSON), gift_message |
| `wishlist_items` | user_id, product_id (unique together) |

A main row is a gift or a hamper box. Its child rows are the hamper contents, wrapping, ribbon and add-ons. Removing the main row removes its children.

Cart rows hold no price: it is always calculated live. Guest wishlists live in the session and merge at login.

A cart is abandoned when it has items and `last_activity_at` is older than the configured period. No status is stored, so it can never be out of date.

### Orders

| Table | Key columns |
| --- | --- |
| `orders` | number (unique), idempotency_key (unique), user_id (nullable), email, phone, status, payment_status, subtotal_paise, discount_paise, delivery_paise, tax_paise, total_paise, coupon_code, gift_from, hide_prices, delivery_date, delivery_slot_id, delivery_slot_label, courier, tracking_number, placed_at |
| `order_items` | order_id, parent_id, role, variant_id (nullable), product_name, variant_name, sku, unit_price_paise, quantity, tax_rate_bp, line_total_paise, personalization (JSON), gift_message |
| `order_addresses` | order_id (unique), recipient_name, phone, line1, line2, city, state, pincode |
| `order_status_histories` | order_id, from_status, to_status, note, is_customer_visible, user_id |
| `payments` | order_id, method, type (charge, refund), amount_paise, status, reference, confirmed_by, confirmed_at |

Order status: `pending → confirmed → in_preparation → shipped → delivered`, with `cancelled` allowed before shipping.

### Promotions, delivery and availability

| Table | Key columns |
| --- | --- |
| `coupons` | code (unique), type (percent, fixed, free_delivery), value, min_order_paise, max_discount_paise, usage_limit, per_customer_limit, used_count, starts_at, ends_at, is_active |
| `category_coupon` | coupon_id, category_id: empty means the whole catalogue |
| `coupon_redemptions` | coupon_id, order_id (unique together), user_id, email, discount_paise |
| `delivery_zones` | name, fee_paise, free_above_paise, transit_days, cod_available, is_active |
| `delivery_pincode_ranges` | zone_id, pincode_from, pincode_to |
| `delivery_slots` | label, starts_at, ends_at, daily_capacity (nullable), surcharge_paise, sort_order, is_active |
| `store_closures` | starts_on, ends_on, scope (deliveries, orders), message |

- Scope `deliveries` blocks those dates in the calendar. Scope `orders` also stops checkout and shows the message.
- Slot usage is counted from orders for that date while the slot row is locked. No separate counter is kept.

### Content and system

| Table | Key columns |
| --- | --- |
| `homepage_sections` | type, eyebrow, heading, body, content (JSON, validated per type), collection_id (nullable), starts_at, ends_at, sort_order, is_active |
| `banners` | placement (hero, promo), eyebrow, heading, body, link_url, link_label, desktop_image, mobile_image, video_path, alt_text, starts_at, ends_at, sort_order, is_active |
| `reviews` | product_id, user_id, order_item_id (unique), rating, title, body, status (pending, approved, rejected), admin_reply |
| `settings` | key (unique), value (JSON) |
| `audit_logs` | user_id, action, subject_type, subject_id, changes (JSON), ip_address |

Settings groups: contact, social links, announcement bar, promotional text, SEO defaults, orders (accepting orders, cut-off time, delivery weekdays, booking window), carts (abandoned after).

A homepage section says where and how something appears. Banners hold slides for the hero and promo sections. Product and collection details are read from the catalogue, never copied.

Laravel's own tables: sessions, cache, jobs, failed_jobs, password_reset_tokens.

## Indexes beyond keys

- `products`: full-text on (name, summary, search_keywords); (status, is_listed, category_id); (kind, status)
- `product_variants`: (product_id, is_active, price_paise)
- `collections`: (type, is_active, sort_order)
- `carts`: last_activity_at
- `orders`: (user_id, placed_at), (status, placed_at), (delivery_date, delivery_slot_id), email
- `reviews`: (product_id, status)
- `stock_movements`: (variant_id, created_at)
- `delivery_pincode_ranges`: (pincode_from, pincode_to)
- `homepage_sections`: (is_active, sort_order)

## Database-level guards

- `stock_on_hand` is unsigned, so overselling fails even if application code is wrong.
- Check constraints: rating between 1 and 5, `pincode_from <= pincode_to`, `starts_on <= ends_on`.
- Foreign keys: restrict deletes on order data, cascade on owned rows such as media and cart items.

## Seeders

- **Base:** categories, collections, delivery zones and slots, homepage sections, settings. Safe in production.
- **Demo:** sample products, boxes, fillers, wrapping, ribbons, coupons, orders. Refuses to run in production.
