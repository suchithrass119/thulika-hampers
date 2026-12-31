# Production Security

Requirements for the live server. **Nothing here has been set up or tested.** Commands and settings are finalised and tested on staging in M012.

## Versions

A PHP version and a Laravel version that both receive security updates. PHP 8.2 must not be used. Operating system security updates are applied automatically.

## Application settings

| Setting | Value |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | The real `https://` address. Requests for any other host are refused, including health checks by IP address. |
| `APP_KEY` | Unique to production, stored in a password manager |
| `DB_USERNAME` | The restricted runtime account. Review privileges again before production and keep migration rights on a separate account wherever practical. |
| `LOG_LEVEL` | `warning` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | Leave unset; it is secure in production |

If a load balancer or proxy is used, its exact address must be configured as trusted. Never trust all proxies.

## Web server

- The site root is `public/`. Nothing above it is reachable.
- Directory listing off. Hidden files refused.
- PHP runs only for `public/index.php`. Upload folders never execute scripts.
- Server version hidden (`ServerTokens Prod`, `ServerSignature Off`, `expose_php=Off`).
- Static files get `X-Content-Type-Options: nosniff` from the web server, because they do not pass through Laravel.
- Request size limits match the upload rules.

After each deployment, `/.env`, `/.git/config`, `/storage/logs/laravel.log` and `/composer.json` must return 403 or 404.

## HTTPS and HSTS

1. Install a certificate with automatic renewal (Let's Encrypt is free). Redirect HTTP to HTTPS.
2. Check every page and asset over HTTPS.
3. Set `SECURITY_HSTS_MAX_AGE=300` and observe for a day.
4. Raise it to `86400`, then `31536000`.

Browsers remember HSTS, so a mistake locks visitors out for that period. Do not skip steps.

## MySQL

- Listens on 127.0.0.1 or a private network only.
- Separate accounts:

```sql
-- Used by the running site
GRANT SELECT, INSERT, UPDATE, DELETE ON thulika.* TO 'thulika_app'@'localhost';

-- Used only while deploying migrations
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES ON thulika.* TO 'thulika_migrate'@'localhost';

-- Used only for backups
GRANT SELECT, SHOW VIEW, TRIGGER, LOCK TABLES ON thulika.* TO 'thulika_backup'@'localhost';
```

To make the audit log append-only, the runtime account would need rights granted per table. Decide in M012.

## File permissions

| Path | Permission |
| --- | --- |
| Code | Owned by the deploy user, not writable by the web server |
| `storage/`, `bootstrap/cache/` | Writable by the web server's group |
| `.env` | `640`, readable by the web server's group only |

Never `777`.

## Backups and recovery

- Daily database dump and uploads, encrypted before leaving the server, with a copy elsewhere.
- Keep 7 daily, 4 weekly and 6 monthly copies, in line with the retention rules in `SECURITY.md`.
- The encryption key and `APP_KEY` are stored separately from the backups. Without `APP_KEY`, encrypted data such as two-factor secrets cannot be read.
- Restore to a separate machine before launch and every three months. Record the date and time taken.

## Logging and monitoring

- Log failed logins, refused access, admin changes, payment confirmations and errors.
- Never log passwords, tokens, payment details or full addresses.
- Alert on repeated failed admin logins, error spikes, low disk space, failed backups and expiring certificates.

## Deployment

1. Back up the database.
2. Install from lock files: `composer install --no-dev`, `npm ci`, `npm run build`.
3. Run `composer audit --locked` and `npm audit`.
4. Run migrations with the migration account.
5. Cache configuration, routes and views.
6. Check the private paths, headers and one test order.

## If something goes wrong

1. Contain: maintenance mode, disable the affected account or feature.
2. Preserve logs and a database copy.
3. Rotate `APP_KEY`, database and mail passwords, and end all sessions as needed.
4. Fix, test and restore.
5. Work out whose data was affected. The owner takes legal advice on notifying them.
6. Record it in `SECURITY-FINDINGS.md`.
