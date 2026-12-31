# Thulika Hampers

*Thoughtfully Curated. Beautifully Gifted.*

A premium gifting storefront and administration, built with Laravel 12, Blade, Tailwind CSS and MySQL 8.

The project is in development. See [progress](docs/PROGRESS.md) for what exists today.

## Quick start

Needs PHP 8.2+, Composer 2, Node.js 22.12+ and npm.

```bash
./setup.sh
php artisan serve
```

Then open http://127.0.0.1:8000. No database is needed yet.

## Common commands

| Command | Purpose |
| --- | --- |
| `npm run dev` | Rebuild assets while editing |
| `npm run build` | Production assets |
| `composer check` | Every quality check and test |
| `composer security` | Package audits and security tests |
| `composer format` | Fix code style |

## Documentation

- [Installation](docs/INSTALLATION.md)
- [Architecture](docs/ARCHITECTURE.md)
- [Database design](docs/DATABASE.md)
- [Roadmap](docs/ROADMAP.md)
- [Progress](docs/PROGRESS.md)
- [Design exploration](docs/M002-1-DESIGN-EXPLORATION.md)
- [Image credits](docs/IMAGE-CREDITS.md)
- [Security](SECURITY.md)

## Before going live

PHP 8.2 is for local development only. Production needs a security-supported PHP and Laravel version, and the [release gate](docs/SECURITY-CHECKLIST.md#production-release-gate) must be complete.
