# Thulika Hampers

*Thoughtfully Curated. Beautifully Gifted.*

A premium gifting storefront and administration, built with Laravel 12, Blade, Tailwind CSS and MySQL 8.

The project is in development. Design A is the approved visual direction and the official foundation for later customer-facing pages. The local homepage is [http://thulika.localhost/](http://thulika.localhost/). The local shop is [http://thulika.localhost/shop](http://thulika.localhost/shop). Administration is [http://thulika.localhost/admin](http://thulika.localhost/admin). M003 is **APPROVED FOR LOCAL DEVELOPMENT**. M004 and M004.1 are ready for review and are not approved. See [progress](docs/PROGRESS.md).

## Quick start

Needs PHP 8.2 for local development, Composer 2, Node.js 22.12+ and npm.

Ubuntu:

```bash
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
bash setup.sh
```

Windows:

```powershell
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
.\setup.ps1
```

Or `setup.bat` from Command Prompt.

The permanent local address is [http://thulika.localhost](http://thulika.localhost), served by Apache. See [local Apache setup](docs/LOCAL-APACHE-SETUP.md). `php artisan serve` remains available for troubleshooting.

The homepage and shop read the local catalogue database. After pulling M004 or M004.1, run `php artisan migrate` and `npm run build`. For sample data, `php artisan db:seed`. Tests need MySQL 8.

## Common commands

| Command | Purpose |
| --- | --- |
| `npm run build` | Compile CSS and JavaScript for Apache |
| `npm run dev` | Optional live rebuild while editing |
| `composer check` | Every quality check and test |
| `composer security` | Package audits and security tests |
| `composer format` | Fix code style |
| `php scripts/export-static-demo.php` | Build the ignored A–F static demonstration package |
| `php scripts/export-homepage-demo.php` | Build the ignored Design A homepage package. Does not upload. |
| `./scripts/deploy-infinityfree.sh` | Build, scan and upload the A–F demonstration over FTPS |
| `php artisan thulika:create-admin` | Create a local administrator. The password is typed with hidden input. |

After frontend edits, run `npm run build` before reviewing the site on Apache.

## Documentation

- [Ubuntu setup](docs/SETUP-UBUNTU.md)
- [Windows setup](docs/SETUP-WINDOWS.md)
- [Local Apache setup](docs/LOCAL-APACHE-SETUP.md)
- [Installation notes](docs/INSTALLATION.md)
- [Database transfer](docs/DATABASE-TRANSFER.md)
- [Backup and restore](docs/BACKUP-RESTORE.md)
- [Cross-platform compatibility](docs/CROSS-PLATFORM-COMPATIBILITY.md)
- [Architecture](docs/ARCHITECTURE.md)
- [Database design](docs/DATABASE.md)
- [Roadmap](docs/ROADMAP.md)
- [Progress](docs/PROGRESS.md)
- [Design exploration](docs/M002-1-DESIGN-EXPLORATION.md)
- [Design preview screenshots](docs/DESIGN-PREVIEWS.md)
- [Free hosting demonstration](docs/M002-4-FREE-HOSTING.md)
- [M003 production homepage](docs/M003-PRODUCTION-HOMEPAGE.md)
- [M003 visual review](docs/M003-VISUAL-REVIEW.md)
- [M003 security report](docs/M003-SECURITY-REPORT.md)
- [M003 approval](docs/M003-APPROVAL.md)
- [M004 product catalogue](docs/M004-PRODUCT-CATALOGUE.md)
- [M004 database design](docs/M004-DATABASE-DESIGN.md)
- [M004 administrator guide](docs/M004-ADMIN-GUIDE.md)
- [M004 security report](docs/M004-SECURITY-REPORT.md)
- [M004 visual review](docs/M004-VISUAL-REVIEW.md)
- [M004.1 administration design system](docs/M004-1-ADMIN-DESIGN-SYSTEM.md)
- [M004.1 catalogue completion](docs/M004-1-CATALOGUE-COMPLETION.md)
- [M004.1 security report](docs/M004-1-SECURITY-REPORT.md)
- [M004.1 functional test report](docs/M004-1-FUNCTIONAL-TEST-REPORT.md)
- [M004.1 visual review](docs/M004-1-VISUAL-REVIEW.md)
- [Image credits](docs/IMAGE-CREDITS.md)
- [Security](SECURITY.md)

## Before going live

PHP 8.2 is for local development only. Production needs a security-supported PHP and Laravel version, HTTPS, and the [release gate](docs/SECURITY-CHECKLIST.md#production-release-gate).
