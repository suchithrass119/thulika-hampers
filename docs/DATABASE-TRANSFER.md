# Database transfer

Use this when moving development data between Ubuntu and Windows. The application itself moves through Git.

## Rules

- Use MySQL 8.x on both machines.
- Use `utf8mb4` and `utf8mb4_0900_ai_ci`.
- Export with the restricted application user, or with an administrator, never by putting the root password in the app.
- Do not commit dumps to Git.
- Do not store dumps in `public/`.
- Do not copy real customer data into development. This project still uses fictitious data only.

## Export

On the source computer, from a private folder outside the web root:

```bash
mysqldump --single-transaction --routines --triggers --default-character-set=utf8mb4 -u thulika -p thulika > thulika-dev.sql
```

`-p` asks for the password. It does not put the password on the command line.

On Windows, run the same `mysqldump` from the MySQL `bin` folder.

## Import

Create the empty database and user first. Then:

```bash
mysql -u thulika -p --default-character-set=utf8mb4 thulika < thulika-dev.sql
```

Update `.env` on the destination if the host, database name or password differ. Keep `DB_USERNAME` as the restricted user.

## Fresh machines

If you do not need old rows, skip the dump. Run migrations and the seeder:

```bash
php artisan migrate --force
php artisan db:seed --force
```

Never use `migrate:fresh` or `db:wipe` unless the owner explicitly asks and the database is disposable.

## Tests

Keep `thulika_test` separate. The test user cannot open the development database. Do not import development data into the test database. Put test credentials in `.env.testing`, never in Git.
