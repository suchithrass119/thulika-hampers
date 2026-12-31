# Cross-platform compatibility

Application source uses Laravel path helpers and environment configuration. Switching between Ubuntu and Windows should not require source edits.

## Supported development targets

- Ubuntu 22.04, 24.04 and 26.04
- Windows 10 and 11
- XAMPP, Laragon and WSL2
- Compatible Apache 2.4 and PHP 8.2 installations

These are development targets. Production must use security-supported operating systems, PHP and Laravel versions.

MySQL 8.x is the database. If a Windows stack provides MariaDB, stop and check compatibility before using it.

## What the project avoids

- Hardcoded machine paths
- Hardcoded Artisan or Vite ports in application code
- Shell commands inside PHP
- `chmod 777`
- Serving the project root

Setup scripts are separate: `setup.sh` for Ubuntu, `setup.ps1` and `setup.bat` for Windows.

## Filenames and line endings

Git stores text with LF. PowerShell and batch files use CRLF on checkout. See `.gitattributes`.

Do not add files whose names differ only by case. A CI check looks for that.

## Storage links

`public/storage` should point only at `storage/app/public`. If a Windows machine cannot create the link, private files stay unpublished. The whole `storage` directory is never public.

## Images

Photograph preparation uses PHP GD. If a Windows GD build lacks AVIF or WebP, setup may keep originals. The shop still runs.

## Checks

```bash
php scripts/check-portability.php
```

`scripts/verify-design.mjs` and `scripts/verify-concepts.mjs` accept only local hosts, including `thulika.localhost`. Pass `http://127.0.0.1:8000` when using the Artisan server.

## What is verified where

| Check | Status |
| --- | --- |
| Ubuntu on the development machine | PASS |
| Windows PHP 8.2 CI | PASS |
| Windows XAMPP runtime | PENDING |
| Windows Laragon runtime | PENDING |
| WSL2 runtime | PENDING |
| Reboot persistence | PENDING |
| Network isolation from another device | PENDING |
| Fresh GitHub clone prerequisite check | PASS |
| Complete fresh GitHub clone installation | PASS on this Ubuntu machine |

A Windows CI pass does not prove XAMPP or Laragon. M002.2 is approved for local development while those pending items remain open.
