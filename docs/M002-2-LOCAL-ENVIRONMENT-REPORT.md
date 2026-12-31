# M002.2 local environment report

Status: **Ubuntu local Apache site is working. Windows, XAMPP, Laragon, reboot and a second physical machine remain unverified. This server is not production-ready.**

Passing tests do not mean the application is secure.

## Environment

| Item | Result |
| --- | --- |
| Project path | `/var/www/html/thulika` |
| Local website URL | `http://thulika.localhost` |
| Apache | 2.4.66, dedicated site enabled, PHP 8.2 module kept |
| Apache automatic startup | PASS — already enabled; not changed |
| MySQL automatic startup | PASS — already enabled; not changed |
| Reboot test | PENDING — computer was not restarted |

## Apache configuration changes

Backups:

- `/var/backups/thulika-m0022-20261231-094837`
- `/home/keltron/.local/share/thulika-m0022-apache-backup`

Enabled:

- `rewrite`
- `/etc/apache2/conf-available/thulika-deny-default.conf` — denies the project on the default host and other hosts
- `/etc/apache2/sites-available/thulika.localhost.conf` — DocumentRoot is `public/` only

The Thulika host uses `AllowOverride None`, rewrite rules in the virtual host, `Require local`, no directory listing, and `SymLinksIfOwnerMatch`. phpMyAdmin and phpPgAdmin are refused on `thulika.localhost` and still return 200 on `http://localhost`.

`000-default.conf` was backed up and left in place. Other sites were not edited.

## Filesystem permissions

No ACLs were present. Setgid was preserved.

| Path | Original | Final |
| --- | --- | --- |
| Project folder | `2700` `keltron:www-data` setgid | `2750` `keltron:www-data` setgid |
| `.env` | `600` `keltron:www-data` | `640` `keltron:www-data` |
| `storage/`, `bootstrap/cache/` | `2775` setgid | unchanged, runtime write |
| Application source files | `664` group-writable | `644`, Apache cannot write them |
| Application source directories | `2775` | `2755` |

The deny rule was enabled **before** the folder mode was relaxed.

## Localhost security verification

| Check | Status |
| --- | --- |
| `http://thulika.localhost/` | PASS 200 |
| `http://localhost/` still Apache default page | PASS |
| `http://localhost/phpmyadmin/` | PASS 200 |
| `http://localhost/phppgadmin/` | PASS 200 |
| `http://thulika.localhost/phpmyadmin/` | PASS 403 |
| `/thulika/.env` on localhost and 127.0.0.1 | PASS 403 |
| `/thulika/.git/config` | PASS 403 |
| `/thulika/composer.json` | PASS 403 |
| `/thulika/storage/logs/laravel.log` | PASS 403 |
| `/thulika/setup.sh` | PASS 403 |
| `/thulika/docs/` | PASS 403 |
| `/thulika/public/` on the default host | PASS 403 |
| Encoded paths such as `/thulika/public/%2e%2e/.env` | PASS 403 |
| `http://thulika.localhost/.env` | PASS 403 |
| Unexpected Host `evil.example` | PASS default page, not the shop; `/thulika/.env` 403 |
| Direct IP with Host `thulika.localhost` | PASS shop, because the request came from this computer |
| Request from another device | PENDING |
| Security headers and CSP | PASS |
| Site without Artisan or Vite | PASS |

## Design verification

| Check | Status |
| --- | --- |
| Compare page | PASS |
| A Timeless Luxury preview | PASS |
| B Romantic Boutique preview | PASS |
| C Contemporary Artisan preview | PASS |
| D Royal Botanical Luxury preview | PASS |
| E Modern Minimalist Luxury preview | PASS |
| F Enchanted Floral Boutique preview | PASS |
| Original A–C showcase | PASS |
| Concept browser checks | PASS 338/338 |
| Original A–C browser checks | PASS 266/266 |
| CSS, JavaScript, fonts, images | PASS |

No design was chosen.

## Database access

Status: **BLOCKED for application use, not changed.**

| Question | Finding |
| --- | --- |
| Credentials | `DB_USERNAME=thulika`, `DB_PASSWORD` is empty. Password was not printed. |
| Host | `127.0.0.1` and `localhost` both returned 1045 access denied |
| User / database | Could not be listed without an administrator login. No root login was attempted. |
| Privileges | Unknown until a successful login |
| Laravel root refusal | Still in place |

The current pages do not need MySQL. Creating the user or setting a password needs a separate approval. See `docs/SETUP-UBUNTU.md`.

## Automated tests and security gate

| Check | Status |
| --- | --- |
| `composer check` | PASS — 59 tests, 2236 assertions |
| `composer security` | PASS — 18 tests, audits clean |
| Gitleaks 8.30.1 | PASS — no leaks |
| Semgrep 1.190.0 | PASS — 0 findings |
| SQL injection feature tests | NOT APPLICABLE — no application queries yet |
| CSRF forms | NOT APPLICABLE — no state-changing forms yet; route middleware test passed |
| Uploads, IDOR, checkout | NOT APPLICABLE |

## Cross-platform status

| Target | Status |
| --- | --- |
| Ubuntu on this machine | PASS |
| Ubuntu 22.04 / 24.04 / 26.04 elsewhere | PENDING |
| Windows 10 / 11 runtime | PENDING |
| XAMPP | PENDING |
| Laragon | PENDING |
| WSL2 | PENDING |
| GitHub Actions Ubuntu | PENDING until the M002.2 push finishes |
| GitHub Actions Windows | PENDING until the M002.2 push finishes |

A Windows runner, if it later passes, does not prove XAMPP or Laragon.

## Existing server findings, not introduced by Thulika

| ID | Status | Notes |
| --- | --- | --- |
| SF-011 | Open | `http://localhost/phpinfo.php` and `http://localhost/medigrid_V2.zip` still return 200. Not modified. |
| SF-012 | Open | FTP, Samba and port 7070 were not changed. |
| SF-010 | Open | PHP 8.2 remains for local development only. |

Do not treat this computer as production-ready while those findings remain.

## GitHub

| Item | Status |
| --- | --- |
| M002.1 commit `8dd203e` pushed | PASS |
| M002.2 commit | See the conversation report after commit |
| Force push | Not used |

## Pending requirements

- Reboot persistence
- Windows, XAMPP, Laragon, WSL2
- Fresh GitHub clone of M002.2
- Access from another device
- MySQL application user
- Owner action on SF-011
- Design choice before M003

## Rollback

```bash
sudo a2dissite thulika.localhost.conf
sudo a2disconf thulika-deny-default
sudo rm -f /etc/apache2/sites-available/thulika.localhost.conf
sudo rm -f /etc/apache2/conf-available/thulika-deny-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
chmod 2700 /var/www/html/thulika
chmod 600 /var/www/html/thulika/.env
```

Restore source modes from `/home/keltron/.local/share/thulika-m0022-permissions/before-source-tighten.txt` if those write bits must return. Set `APP_URL` back only if you want the Artisan address again. Leave other websites unchanged.
