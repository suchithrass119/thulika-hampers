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
git clone <repository> thulika
cd thulika
./setup.sh
php artisan serve
```

Open http://127.0.0.1:8000. While editing styles or scripts, run `npm run dev` in a second terminal.

`setup.sh` checks requirements, installs from the lock files, creates `.env` if there is none, and builds assets. It refuses to run as root, never changes an existing `.env`, and can be run again at any time.

| Command | Effect |
| --- | --- |
| `./setup.sh --check` | Checks requirements, changes nothing |
| `./setup.sh --migrate` | Also runs migrations |
| `PHP_BIN=php8.2 ./setup.sh` | Uses a specific PHP |

## Database

Not needed to start the site until M005. Create the databases once, as a MySQL administrator:

```sql
CREATE DATABASE thulika CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE DATABASE thulika_test CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER 'thulika'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
GRANT ALL PRIVILEGES ON thulika.* TO 'thulika'@'localhost';
GRANT ALL PRIVILEGES ON thulika_test.* TO 'thulika'@'localhost';
```

The application refuses to start with the MySQL `root` account. Put the password in `DB_PASSWORD` in `.env`, then run `./setup.sh --migrate`.

## If the project is inside a web server folder

Under `/var/www/html`, Apache would serve the source code and `.env`. Without changing Apache, keep the folder private:

```bash
chmod 700 /var/www/html/thulika
```

To open the site through Apache as well, at `http://localhost/thulika/public/index.php`, run this optional script. It adds one Apache rule that serves only `public/`, only to the same computer, and blocks everything else:

```bash
sudo ./scripts/apache-local.sh            # enable
sudo ./scripts/apache-local.sh --remove   # undo
```

Git does not store folder permissions, so repeat the step you chose on each machine where the project is in such a folder. `setup.sh` warns if it is needed. A clone in your home directory avoids the issue.

## Quality checks

```bash
composer check
```

This validates `composer.json`, checks platform requirements, and runs Pint, Larastan and the tests.

```bash
composer security
```

This audits Composer and npm packages, which needs internet access, and runs the security tests.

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

### Planned, resolved together against PHP 8.2.37 but not installed

| Package | Version | Milestone | License |
| --- | --- | --- | --- |
| `@alpinejs/csp` | 3.17.6 | M002 | MIT |
| `gsap` | 3.15.1 | M002 | **Not open source, see below** |
| `lucide-static` | 1.96.0 | M002 | ISC |
| `@fontsource-variable/cormorant-garamond` | 6.0.1 | M002 | OFL-1.1 |
| `@fontsource-variable/manrope` | 6.0.0 | M002 | OFL-1.1 |
| `laravel/fortify` | 1.45.0 | M005 | MIT |
| `intervention/image` | 3.11.10 | M006 | MIT |

Intervention Image stays on version 3, because version 4 needs PHP 8.3.

### Non-open-source dependency: GSAP

GSAP is owned by Webflow and distributed under its [standard "no charge" license](https://gsap.com/community/standard-license/). Commercial websites may use it free of charge. It may not be used to build a visual animation tool that competes with Webflow, and its copyright notices must stay. This project is within those terms.

Two indirect PHP packages, `nette/schema` and `nette/utils`, offer a choice of licenses. They are used under BSD-3-Clause.
