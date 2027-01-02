# M004.2D: Royal Luxury Business Suite

2 January 2027. Dashboard K is the official administration dashboard for review. **M004.2D is not approved.** M005 has not started.

Official URL: [http://thulika.localhost/admin](http://thulika.localhost/admin)

## What changed

- The owner approved Dashboard K, Royal Luxury Business Suite.
- Dashboard Designs A to J were rejected and removed from the active comparison. Git history still holds the earlier preview commits.
- The administration sidebar, top bar and dashboard now follow the approved reference.
- Catalogue, category, occasion, collection, inventory and account links remain. Orders, customers, payments and reports stay marked as unavailable.
- Figures come from the local catalogue. The reference image numbers, growth percentages, revenue history and best-selling labels are not used.

## Current figures

The dashboard shows live counts for total products, active products, categories and collections. Analytics show products by category, featured hampers with rupee prices, and low-stock or sold-out alerts. Recent activity uses authorized audit records and catalogue names.

## Screenshots

Stored in `docs/m004-2d-dashboard/`:

- `dashboard-k-reference.jpg`
- `reference-comparison.png`
- `dashboard-1440-viewport.png`
- `dashboard-1440.png`
- `dashboard-1920.png`
- `dashboard-1024.png`
- `dashboard-768.png`
- `dashboard-390.png`
- `dashboard-375.png`
- `dashboard-320.png`
- `admin-products-1440.png`
- `report.json`

## Verification

| Check | Result |
| --- | --- |
| Widths 320, 375, 390, 768, 1024, 1440, 1920 | No horizontal overflow |
| Keyboard | Add product receives focus |
| Reduced motion | KPI transition duration 0.001s |
| axe colour contrast | 0 violations, 67 passes, 22 incomplete nodes |
| Search | `Rose` returns Rose Reverie |
| Notifications | Real low-stock and sold-out alerts only |
| Profile menu | Account settings, account security, view shop, sign out |
| Browser load at 1440px | 59 ms load, 60 ms first contentful paint |

## Performance

| Measurement | Before | After |
| --- | --- | --- |
| Official `/admin` queries | 14 | 8 |
| Official `/admin` time | 26.3 ms | 34.2 ms on the first measured request |

The later request is not a like-for-like speed claim. Query count fell after catalogue reads were cached for the request and duplicate alert queries were removed.

## Remaining limitations

- Revenue, orders, customers and sales charts wait for those modules.
- 1440px and 1920px page heights remain slightly taller than a 900px viewport because of the demonstration notice and footer.
- Gift artwork is a local crop of the approved reference.
- Windows, ZAP, HTTPS and a screen-reader review were not tested.
- M004.2D is not approved.
