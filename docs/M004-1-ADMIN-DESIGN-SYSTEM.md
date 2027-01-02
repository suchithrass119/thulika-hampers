# M004.1: Administration Design System

2 January 2027. Ready for the owner's visual and functional review. **M004.1 is not approved.** M004 remains unapproved. M005 has not started.

The official administration design is **Burgundy Professional Administration**, matching the approved reference in `docs/m004-1-admin/approved-admin-reference.png`. Customer-facing Design A was not redesigned.

## Colour tokens

These tokens live in `resources/css/admin.css`. They follow the burgundy, ivory and champagne direction already used by Design A.

| Token | Value | Use |
| --- | --- | --- |
| `--admin-sidebar` | `#3f1c27` | Left sidebar |
| `--admin-top` | `#632d3c` | Top bar, title bars, primary buttons, table headers |
| `--admin-active` | `#8a4a58` | Active menu item |
| `--admin-page` | `#f6efe6` | Main background |
| `--admin-card` | `#fffdf9` | Cards, forms, panels |
| `--admin-blush` | `#f6e8e6` | Alternate table rows |
| `--admin-champagne` | `#c6a46c` | Branding and focus accents |
| `--admin-ink` | `#3f1c27` | Headings |
| `--admin-text` | `#2b2422` | Body text |
| `--admin-muted` | `#6a5b56` | Secondary text |
| `--admin-success` | `#2f6b45` | Active and in-stock only |
| `--admin-warning` | `#8a5a12` | Draft, low stock, inactive |
| `--admin-danger` | `#9b2323` | Archived, sold out, errors |
| `--admin-info` | `#3f4d73` | Made to order |

Purple, forest green and olive are not used as the administration theme. Green is reserved for success states.

## Layout

The shared layout is `resources/views/admin/layout.blade.php`.

- Full-height burgundy sidebar with the Thulika Hampers wordmark, administrator name and role, menu search, grouped navigation and icons
- Collapsible desktop sidebar, with the preference stored in `localStorage` key `thulika-admin-sidebar`
- Mobile drawer below 1024px
- Wine top bar with the sidebar toggle, the title **Thulika Hampers — Administration**, and a profile menu for account settings, account security, the shop and sign out
- Ivory content area, breadcrumbs, burgundy title bars, cards, tables and a footer
- Footer year is generated with `now()->year`

No fake notifications or unused header controls are shown.

## Navigation

`App\Modules\Catalog\Support\AdminNavigation` builds the menu from the signed-in administrator's policies.

Enabled now:

- Overview: Dashboard
- Catalogue: Products, Categories, Occasions, Collections, Inventory
- Administration: Account settings, Account security

Sales, customers, marketing, reports, users, audit logs and website settings are hidden until those modules exist. The menu does not contain broken links.

Menu search filters the visible items. Groups can be expanded or collapsed. Keyboard users can tab through the search field, group buttons, links and the profile menu. Escape closes the mobile drawer and the profile menu.

## Reusable components

| Component | File |
| --- | --- |
| Master layout | `resources/views/admin/layout.blade.php` |
| Sidebar | `x-admin.sidebar` |
| Top navigation and profile menu | `x-admin.topbar` |
| Breadcrumbs | `x-admin.breadcrumbs` |
| Title bar | `x-admin.titlebar` |
| Pagination | `x-admin.pagination` |
| Confirmation dialog | `x-admin.confirm` |
| Status badge | `x-admin.badge` |
| Alert | `x-admin.alert` |
| Empty state | `x-admin.empty` |
| Footer | `x-admin.footer` |

Forms reuse the existing `x-ui.field` labels and controls, styled for the administration pages.

List and form pages also use these Blade wrappers, so maintainers can change a button or table once:

| Component | File | Purpose |
| --- | --- | --- |
| `x-admin.button` | `resources/views/components/admin/button.blade.php` | Primary or ghost action, as a button or link |
| `x-admin.card` | `resources/views/components/admin/card.blade.php` | Ivory content panel |
| `x-admin.stat` | `resources/views/components/admin/stat.blade.php` | Dashboard statistic |
| `x-admin.filters` | `resources/views/components/admin/filters.blade.php` | Filter form with Apply and Reset |
| `x-admin.filter` | `resources/views/components/admin/filter.blade.php` | One labelled filter field |
| `x-admin.table` | `resources/views/components/admin/table.blade.php` | Scrollable data table |
| `x-admin.toolbar` | `resources/views/components/admin/toolbar.blade.php` | Add-button row above a list |

The visual appearance still comes from the shared `admin-*` classes in `resources/css/admin.css`. Tailwind CSS 4 remains the official frontend framework. Image previews use the existing preview markup.

JavaScript is in `resources/js/admin.js`. It uses no `innerHTML`, `eval` or inline scripts. Image previews use `FileReader` data URLs, which the current CSP allows through `img-src 'self' data:`.

## Management pages

List pages follow the approved reference:

- Burgundy title bar
- Labelled filters, search, sort and records per page
- Reset filters
- Add button
- Alternating white and blush rows
- Status badges
- View, edit, archive or restore actions
- Confirmation dialogs
- Server-side pagination and total counts

Allowed page sizes are 10, 20 and 50. Sort fields are allowlisted in `AdminIndexRequest`.

## Accessibility notes

Focus rings use champagne outlines. Form labels are present. Reduced-motion rules disable sidebar transitions. Administration token pairs and live axe-core `color-contrast` checks are recorded in `M004-1-APPROVAL-EVIDENCE.md`. A screen-reader review was not completed.
