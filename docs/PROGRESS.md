# Thulika Hampers: Progress

Updated at the end of each milestone. Only verified results are listed as passing.

| Milestone | State |
| --- | --- |
| M001 Project foundation | Complete, awaiting your review |
| M002 Premium brand design system | Not started, awaiting approval |
| M003 to M012 | Not started |

## M001: Project foundation (29 December 2026)

### What exists

- Laravel 12.78.0 on PHP 8.2.37, with Vite 7 and Tailwind CSS 4.
- Module routing: any `app/Modules/*/routes.php` is loaded automatically.
- `setup.sh`, `.env.example`, both lock files, README and documentation.
- A plain holding page. It is not a design proposal.
- Safeguards: strict Eloquent models outside production, and destructive database commands blocked in production.

### Verified

| Check | Result |
| --- | --- |
| Composer platform requirements on PHP 8.2.37 | Pass, no bypass |
| Pint, Larastan level 8 as PHP 8.2 | Pass |
| Tests | 7 passed, 15 assertions |
| Composer and npm security audits | No known issues |
| Fresh clone in another folder: `setup.sh`, all checks, site starts | Pass |
| `setup.sh` run twice with an edited `.env` | `.env` unchanged |
| `setup.sh` with PHP 8.1, and with missing extensions | Stops with a clear message |
| Laravel's default migrations: up, down, up | Pass on a temporary MySQL 8.4 instance |
| `migrate:fresh` in production mode | Blocked |
| Apache access to the project folder, including `.env` | 403 |

### Not verified

- Installation on a second physical Ubuntu machine.
- PHP versions other than 8.2.
- The real MySQL server: the `thulika` databases do not exist there yet.
- The holding page at phone width.

### Decisions

- Laravel Sail, Pail, Axios and Concurrently were removed from the skeleton as unnecessary.
- Sessions, cache and queue use files until M005, so no database is needed to start.
- The skeleton's sample user with a known password was removed from the seeder.
- The folder is set to owner-only access because it is inside Apache's web root.

### Open items

| Item | Needed by |
| --- | --- |
| Logo files, if they exist | M002 |
| MySQL databases and user | M005 |
| Payment methods for version 1 | M009 |
| Supported PHP version, then a supported Laravel version | Before public launch |
