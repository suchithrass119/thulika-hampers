# Thulika Hampers: Installation

Status: **approved with corrections on 29 December 2026** (revision 2).

## Requirements

| Tool | Minimum | Development machine |
| --- | --- | --- |
| Ubuntu | 24.04 | 26.04 |
| PHP CLI | 8.2 | 8.2.37 |
| Composer | 2.x | 2.11.3 |
| Node.js | 22.12 | 22.22.1 |
| npm | 9 | 9.2.0 |
| MySQL | 8.0 (from M005) | 8.4.13 |
| Git | 2.x | 2.53.0 |

PHP extensions: bcmath, curl, dom, fileinfo, gd, intl, mbstring, openssl, pdo_mysql, tokenizer, xml, zip.

Hardware: 2 CPU cores, 4 GB RAM and 3 GB free disk; 8 GB RAM is more comfortable.

The project never installs or upgrades system software. If something is missing, `setup.sh` names it and stops.

## Install

```bash
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
bash setup.sh
```

Windows uses `.\setup.ps1` or `setup.bat`. Details: [SETUP-UBUNTU.md](SETUP-UBUNTU.md), [SETUP-WINDOWS.md](SETUP-WINDOWS.md).

The permanent local address is `http://thulika.localhost` after Apache is configured. See [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md). `php artisan serve` is optional.

While editing styles or scripts, run `npm run build` before viewing the site on Apache. `npm run dev` is optional.

`setup.sh` checks requirements, installs from the lock files, creates `.env` if there is none, and builds assets. It refuses to run as root, never overwrites credentials, and can be run again at any time.

| Command | Effect |
| --- | --- |
| `./setup.sh --check` | Checks requirements, changes nothing |
| `./setup.sh --migrate` | Also runs migrations and the seeder when the database is ready |
| `PHP_BIN=php8.2 ./setup.sh` | Uses a specific PHP |

## Database

Not needed to start the site until M005. Create `thulika` and `thulika_test`, plus the matching restricted users, as a MySQL administrator. Full SQL is in [SETUP-UBUNTU.md](SETUP-UBUNTU.md). Development credentials go in `.env`. Testing credentials go in `.env.testing`. Do not grant rights on other databases, and do not put the MySQL `root` password in either file.

The application refuses to start with the MySQL `root` account. Tests refuse the development database and the development database user. Put the development password in `.env`, then run `./setup.sh --migrate`.

## If the project is inside a web server folder

Under `/var/www/html`, Apache would serve the source code and `.env` if the project root were reachable. Enable the default-host deny rule before relaxing folder permissions. The dedicated host serves only `public/`, only to this computer. See [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md).

The older helper `scripts/apache-local.sh` is kept for the previous `localhost/.../public` rule. Prefer the `thulika.localhost` site.

## Quality checks

```bash
composer check
```

This validates `composer.json`, checks platform requirements, and runs Pint, Larastan and the tests.

```bash
composer security
```

This audits Composer and npm packages, which needs internet access, and runs the security tests.

### Design review

With the site running, open `/dev/design-system`. It exists only when `APP_ENV` is `local` or `testing`.

| Command | Purpose |
| --- | --- |
| `node scripts/verify-design.mjs` | Browser checks at seven widths. Defaults to `http://thulika.localhost`. Needs Google Chrome. |
| `node scripts/verify-concepts.mjs` | Browser checks for the six homepage previews. Compare them at `/dev/design-system/compare`. |
| `composer images` | Prepares photographs after one is replaced. `setup.sh` also runs it. |
| `php scripts/export-static-demo.php` | Builds the ignored static demonstration package. Run `npm run build` first. |
| `./scripts/deploy-infinityfree.sh` | Builds, scans and uploads the demonstration to InfinityFree over FTPS. Asks for the password locally. |
| `npm run icons` | Rebuilds the icon file after changing the list in `scripts/build-icons.mjs` |

## PHP version policy

- `composer.json` sets the Composer platform to PHP 8.2.37, so the lock file only contains packages that support it.
- Larastan analyses the code as PHP 8.2.
- `--ignore-platform-reqs` is never used.

**Before public launch, PHP must be upgraded.** PHP 8.2 security support ends on 31 December 2026. Laravel 12 security support ends on 24 February 2027, and Laravel 13 needs PHP 8.3 or later. PHP 8.2 is for local development only.

## Dependencies

### Installed in M001

| Package | Version | Purpose | License |
| --- | --- | --- | --- |
| `laravel/framework` | 12.78.0 | Framework | MIT |
| `laravel/tinker` | 2.11.1 | Console | MIT |
| `fakerphp/faker` (dev) | 1.24.1 | Test data | MIT |
| `larastan/larastan` (dev) | 3.16.0 | Static analysis | MIT |
| `laravel/pint` (dev) | 1.30.7 | Code style | MIT |
| `mockery/mockery` (dev) | 1.6.15 | Test doubles | BSD-3-Clause |
| `nunomaduro/collision` (dev) | 8.10.0 | Readable test output | MIT |
| `phpunit/phpunit` (dev) | 11.5.58 | Tests | BSD-3-Clause |
| `vite` | 7.3.8 | Build | MIT |
| `laravel-vite-plugin` | 2.1.0 | Build | MIT |
| `tailwindcss`, `@tailwindcss/vite` | 4.3.5 | Styling | MIT |

### Installed in M002

All are build-time packages; the results are served from our own site.

| Package | Version | Purpose | License |
| --- | --- | --- | --- |
| `@alpinejs/csp` | 3.17.6 | Small interactions, in the build that needs no `unsafe-eval` | MIT |
| `gsap` | 3.15.1 | Animation | **Not open source, see below** |
| `lucide-static` | 1.95.0 | Icons | ISC |
| `axe-core` | 4.14.1 | Accessibility checks, never shipped | MPL-2.0 |
| `@fontsource-variable/playfair-display` | 5.3.1 | Font | OFL-1.1 |
| `@fontsource-variable/cormorant-garamond` | 5.3.1 | Font | OFL-1.1 |
| `@fontsource-variable/fraunces` | 5.3.2 | Font | OFL-1.1 |
| `@fontsource-variable/manrope` | 5.3.2 | Font | OFL-1.1 |
| `@fontsource-variable/dm-sans` | 5.3.1 | Font | OFL-1.1 |
| `@fontsource/allura` | 5.3.1 | Font | OFL-1.1 |

### Installed in M002.1

| Package | Version | Purpose | License |
| --- | --- | --- | --- |
| `@fontsource-variable/bodoni-moda` | 5.3.1 | Font for concept D | OFL-1.1 |
| `@fontsource-variable/jost` | 5.3.1 | Font for concept D | OFL-1.1 |
| `@fontsource/instrument-serif` | 5.3.1 | Font for concept E | OFL-1.1 |
| `@fontsource-variable/instrument-sans` | 5.3.1 | Font for concept E | OFL-1.1 |
| `@fontsource-variable/newsreader` | 5.3.1 | Font for concept F | OFL-1.1 |
| `@fontsource-variable/figtree` | 5.3.1 | Font for concept F | OFL-1.1 |
| `@fontsource/mrs-saint-delafield` | 5.3.1 | Font for concept F | OFL-1.1 |

Fonts that only the rejected directions use are removed once a direction is chosen.

### Planned, resolved together against PHP 8.2.37 but not installed

| Package | Version | Milestone | License |
| --- | --- | --- | --- |
| `laravel/fortify` | 1.45.0 | M005 | MIT |
| `intervention/image` | 3.11.10 | M006 | MIT |

Intervention Image stays on version 3, because version 4 needs PHP 8.3.

### Non-open-source dependency: GSAP

GSAP is owned by Webflow and distributed under its [standard "no charge" license](https://gsap.com/community/standard-license/). Commercial websites may use it free of charge. It may not be used to build a visual animation tool that competes with Webflow, and its copyright notices must stay. This project is within those terms.

Two indirect PHP packages, `nette/schema` and `nette/utils`, offer a choice of licenses. They are used under BSD-3-Clause.
