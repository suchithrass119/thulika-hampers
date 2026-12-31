# Ubuntu setup

This guide installs Thulika Hampers on Ubuntu 22.04, 24.04 or 26.04. It does not install system packages for you.

## What you need

| Tool | Version |
| --- | --- |
| PHP | 8.2 for local development. Production needs a supported PHP. |
| PHP extensions | bcmath, curl, dom, fileinfo, gd, intl, mbstring, openssl, pdo_mysql, tokenizer, xml, zip |
| Composer | 2 |
| Node.js | 22.12 or later |
| npm | Comes with Node.js |
| MySQL | 8.x. MariaDB is not a silent substitute. |
| Apache | 2.4, for `http://thulika.localhost` |
| Git | 2 |

PHP 8.2 security support ends on 31 December 2026. Use it only on a development machine.

## Install

```bash
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
bash setup.sh
```

If the folder is named `thulika`, that is fine. The setup script does not depend on the folder name.

`setup.sh`:

- checks PHP, extensions, Composer, Node.js, npm and the MySQL client
- installs from `composer.lock` and `package-lock.json`
- creates `.env` only when it is missing
- generates `APP_KEY` only when `.env` is new
- leaves an existing `.env` unchanged, except that it can fill an empty `DB_PASSWORD` if you type one
- builds photographs and frontend assets
- never uses `sudo`, never installs packages, never resets a database

Run it again at any time. Use `bash setup.sh --check` to inspect requirements only.

## Database

The shop can start without a database until accounts and orders exist. Tests need MySQL 8.

Ask a MySQL administrator to create a restricted user. Do not put the MySQL `root` password in `.env`.

Laravel uses `DB_HOST=127.0.0.1`, so create the local account for both `localhost` and `127.0.0.1`. Use a unique password. Do not grant rights on other databases.

```sql
CREATE DATABASE thulika CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE DATABASE thulika_test CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER 'thulika'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
CREATE USER 'thulika'@'127.0.0.1' IDENTIFIED BY 'choose-a-strong-password';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, LOCK TABLES, CREATE TEMPORARY TABLES ON thulika.* TO 'thulika'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, LOCK TABLES, CREATE TEMPORARY TABLES ON thulika.* TO 'thulika'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, LOCK TABLES, CREATE TEMPORARY TABLES ON thulika_test.* TO 'thulika'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, LOCK TABLES, CREATE TEMPORARY TABLES ON thulika_test.* TO 'thulika'@'127.0.0.1';
```

On the current development machine those accounts have not been created yet. That change needs the owner's approval.

Put the password in `DB_PASSWORD` in `.env`, then:

```bash
bash setup.sh --migrate
```

That runs pending migrations and the seeder. It does not wipe existing tables.

## Website address

After Apache is configured, open [http://thulika.localhost](http://thulika.localhost).

See [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md). Apache and MySQL should start with the computer. Check with:

```bash
systemctl is-enabled apache2 mysql
systemctl is-active apache2 mysql
```

Do not enable a service until you intend to. On this project those services were already enabled.

## Frontend assets

The site uses compiled files. You do not need `npm run dev` for normal viewing.

After you change CSS or JavaScript:

```bash
npm run build
```

If `public/hot` exists, Laravel will try to load the Vite development server. Delete `public/hot` when that server is not running.

## Troubleshooting server

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Then open `http://127.0.0.1:8000`. This is optional.

## If something is missing

`setup.sh` names the missing tool and stops. Install that tool with Ubuntu's package manager yourself, then run the script again.
