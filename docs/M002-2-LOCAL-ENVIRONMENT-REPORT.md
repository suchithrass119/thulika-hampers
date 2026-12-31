# M002.2 local environment report

Status: **Ubuntu local Apache site is working. Database user creation waits for approval. Windows XAMPP, Laragon, WSL2, reboot and another-device access remain unverified. This server is not production-ready.**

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

Runtime write remains only on `storage/` and `bootstrap/cache/`. Rechecked on 31 December 2026: those directories are `2775`, source is not group-writable, `.env` is not world-readable.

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
| Direct IP with Host `thulika.localhost` from this computer | PASS shop, because `Require local` allows the server's own address |
| Request from another device | PENDING |
| Security headers and CSP | PASS |
| Site without Artisan or Vite | PASS |
| Live rollback executed | NOT APPLICABLE — backups and original modes are recorded; the working site was left in place |

### Test from another device

Do this from a phone or another computer on the same network. Do not change this server.

1. On this computer, note the LAN address with `hostname -I`. On 31 December 2026 it was `192.168.13.205`.
2. From the other device, open `http://192.168.13.205/`. Expect the default Apache page or a refusal, not Thulika source files.
3. From the other device, open `http://192.168.13.205/thulika/.env`. Expect 403 or no file contents.
4. From the other device, open `http://thulika.localhost/`. Expect failure unless that device has a hosts entry. If you add a temporary hosts entry pointing at this computer, expect 403, because `Require local` allows only this machine.

Remove any temporary hosts entry afterwards.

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

Status: **BLOCKED until the owner approves creating the missing user and databases.**

Read-only administrator inspection on 31 December 2026, without printing secrets:

| Question | Finding |
| --- | --- |
| Exact cause | MySQL user `thulika` does not exist. Databases `thulika` and `thulika_test` do not exist. |
| `.env` | `DB_USERNAME=thulika`, `DB_HOST=127.0.0.1`, `DB_PASSWORD` empty. Password was not printed. |
| Client error | 1045 access denied for both `127.0.0.1` and `localhost` |
| Other databases | `hms` and `phpmyadmin` exist and were not changed |
| Laravel root refusal | Still in place |

No user, password, privilege or database was created or reset.

### Proposed SQL, waiting for approval

Create a unique password at approval time. Store it only in `.env`. Do not commit it.

Laravel uses `DB_HOST=127.0.0.1`, so the account is needed for both `localhost` and `127.0.0.1`. Both are local only.

```sql
CREATE DATABASE thulika CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE DATABASE thulika_test CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

CREATE USER 'thulika'@'localhost' IDENTIFIED BY 'replace-with-a-unique-password';
CREATE USER 'thulika'@'127.0.0.1' IDENTIFIED BY 'replace-with-a-unique-password';

GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES,
      LOCK TABLES, CREATE TEMPORARY TABLES
  ON thulika.* TO 'thulika'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES,
      LOCK TABLES, CREATE TEMPORARY TABLES
  ON thulika.* TO 'thulika'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES,
      LOCK TABLES, CREATE TEMPORARY TABLES
  ON thulika_test.* TO 'thulika'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES,
      LOCK TABLES, CREATE TEMPORARY TABLES
  ON thulika_test.* TO 'thulika'@'127.0.0.1';
```

These grants do not include `hms`, `phpmyadmin`, or MySQL administration rights.

### Migrations reviewed, not executed

| File | `up()` | Destructive? |
| --- | --- | --- |
| `0001_01_01_000000_create_users_table.php` | Creates `users`, `password_reset_tokens`, `sessions` | No |
| `0001_01_01_000001_create_cache_table.php` | Creates `cache`, `cache_locks` | No |
| `0001_01_01_000002_create_jobs_table.php` | Creates `jobs`, `job_batches`, `failed_jobs` | No |

`down()` methods drop those tables. After approval, only `php artisan migrate --force` would run. `migrate:fresh`, `migrate:rollback` and `db:wipe` would not.

The current pages still do not need MySQL.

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
| Windows PHP 8.2 CI | PASS — GitHub Actions job `Windows, PHP 8.2 (no XAMPP or Laragon)` |
| Windows XAMPP runtime | PENDING |
| Windows Laragon runtime | PENDING |
| WSL2 runtime | PENDING |
| Fresh GitHub clone prerequisite check | PASS |
| Complete fresh GitHub clone installation | PASS — `bash setup.sh` in `/tmp/thulika-m0022-github-full` from `e5ea01e`; clone Artisan page returned 200 |
| GitHub Actions Ubuntu, PHP 8.2, MySQL 8.4 | PASS |

A Windows CI pass does not prove XAMPP or Laragon.

## Reboot verification checklist

Do not restart unless you choose to. After a manual reboot:

1. Sign in and wait for the desktop or network.
2. Run `systemctl is-active apache2 mysql`. Both should be `active`.
3. Open `http://thulika.localhost/`. The holding page should load with CSS.
4. Open `http://thulika.localhost/dev/design-system/compare`. All six designs should still be listed.
5. Open `http://localhost/`. The previous default site should still work.
6. Open `http://localhost/thulika/.env`. Expect 403.
7. Confirm no terminal is running `php artisan serve` or `npm run dev`.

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
| M002.1 commit `8dd203e` | PASS pushed |
| M002.2 commit `e5ea01e` | PASS pushed |
| Remaining-work documentation | Recorded after this report update |
| Force push | Not used |

## Pending requirements

- Approval to create the MySQL user and databases
- Reboot persistence
- Windows XAMPP, Laragon and WSL2 runtime
- Access from another device
- Owner action on SF-011
- Design choice before M003

## Rollback

Live rollback was not executed.

Apache and deny-rule backups are in `/var/backups/thulika-m0022-20261231-094837`.

```bash
sudo a2dissite thulika.localhost.conf
sudo a2disconf thulika-deny-default
sudo rm -f /etc/apache2/sites-available/thulika.localhost.conf
sudo rm -f /etc/apache2/conf-available/thulika-deny-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

Exact original ownership and modes:

```bash
chown keltron:www-data /var/www/html/thulika /var/www/html/thulika/.env
chmod 2700 /var/www/html/thulika
chmod 600 /var/www/html/thulika/.env
```

The snapshot `/home/keltron/.local/share/thulika-m0022-permissions/before-source-tighten.txt` was taken after the folder became `2750`, and before source write bits were removed. Use it only to restore source modes such as `2775` directories and `664` files. Then apply `2700` and `600` as above. There were no ACLs to restore.

Leave `rewrite` enabled if other sites need it. Set `APP_URL` back only if you want the Artisan address again. Leave other websites unchanged.
