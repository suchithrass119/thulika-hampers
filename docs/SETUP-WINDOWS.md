# Windows setup

This guide covers Windows 10 and Windows 11, including XAMPP, Laragon and WSL2. Application source code does not change between these setups.

Windows PHP 8.2 CI has passed. Windows XAMPP runtime, Windows Laragon runtime and WSL2 runtime have not been tested. Treat those steps as instructions, not as verified results. A Windows CI pass does not prove XAMPP or Laragon.

## What you need

- Git for Windows
- PHP 8.2 with the extensions listed in [SETUP-UBUNTU.md](SETUP-UBUNTU.md)
- Composer 2
- Node.js 22.12 or later
- MySQL 8.x
- Apache from XAMPP, Laragon, or a compatible install

Prefer PHP from [windows.php.net](https://windows.php.net/download/) or from XAMPP/Laragon. Enable `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql` and `zip` in `php.ini`.

GD builds on some Windows packages cannot write AVIF or WebP. Photograph preparation may then keep the original format. That is a local limitation, not a reason to change application code.

Clone into a folder you own, such as `C:\Users\you\thulika-hampers`. Avoid `C:\xampp\htdocs` unless you understand Apache document roots. Paths with spaces are supported.

## Install

PowerShell:

```powershell
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
.\setup.ps1
```

Command Prompt:

```bat
git clone https://github.com/suchithrass119/thulika-hampers.git
cd thulika-hampers
setup.bat
```

`setup.bat` only starts `setup.ps1`. It does not change the PowerShell execution policy. If Windows refuses to run the script, start PowerShell yourself and run `.\setup.ps1` according to your organisation's policy. Do not disable Defender, the firewall or antivirus.

If PHP, Composer, Node or MySQL are not on `PATH`, set:

| Variable | Meaning |
| --- | --- |
| `PHP_BIN` | Full path to `php.exe` |
| `COMPOSER_BIN` | Full path to Composer |
| `NODE_BIN` | Full path to `node.exe` |
| `NPM_BIN` | Full path to `npm.cmd` |
| `MYSQL_BIN` | Full path to `mysql.exe` |

The script also looks in common XAMPP and Laragon folders.

## Database

Create the same MySQL 8 databases and restricted users as on Ubuntu. See [SETUP-UBUNTU.md](SETUP-UBUNTU.md). Put development credentials in `.env` and testing credentials in `.env.testing`. XAMPP often ships MariaDB. Check with `mysql --version` or `SELECT VERSION();`. If it is MariaDB, stop and decide before continuing. Do not put `root` in `.env` or `.env.testing`.

Then:

```powershell
.\setup.ps1 -Migrate
```

## Hosts file

Modern browsers usually send `*.localhost` to this computer. If `http://thulika.localhost` does not open, add this one line to `C:\Windows\System32\drivers\etc\hosts` as Administrator:

```text
127.0.0.1 thulika.localhost
```

Do not change other lines. Then follow [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md).

## Apache, XAMPP and Laragon

See [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md). Start Apache and MySQL from the XAMPP or Laragon window, or set those programs to start with Windows. The shop must not need an open terminal.

## Storage links

`setup.ps1` tries `php artisan storage:link`. If Windows blocks the link, private files stay in `storage\app` and are not published. Public product images used today live under `public/`. Enable Windows Developer Mode only if you need the link later.

## WSL2

Inside Ubuntu on WSL2, follow the Ubuntu guide. Use Apache inside WSL or Windows, not both on port 80.

## After frontend edits

```powershell
npm run build
```
