# Backup and restore

Moving the project is six separate pieces. Git holds only the first.

| Piece | Where it lives | GitHub |
| --- | --- | --- |
| Application source, scripts, docs, lock files | Git | Yes |
| Database records | MySQL dump in a private folder | No |
| Environment configuration | `.env` | No |
| Application encryption key | `APP_KEY` inside `.env` | No |
| Private uploaded files | `storage/app` | No |
| Public uploaded files | `storage/app/public` and generated files under `public/` | Only files the project already tracks |

## Backup

1. Commit or push source if that is intended. Do not commit `.env`.
2. Copy `.env` to a private backup folder outside the project, or into a password manager. It contains `APP_KEY` and the database password.
3. Export the database as in [DATABASE-TRANSFER.md](DATABASE-TRANSFER.md).
4. Copy `storage/app` if uploads exist. Today most photographs are generated from files already in the repository.
5. Store backups off the web root. Do not upload them to GitHub. Do not use a paid backup service for this project.

## Restore on another computer

1. Clone the repository.
2. Run `bash setup.sh` or `.\setup.ps1`.
3. Restore the saved `.env`, including the original `APP_KEY`. A new key cannot decrypt data encrypted with the old key.
4. Create the MySQL user and import the dump if you need the old records.
5. Copy private uploads back into `storage/app`.
6. Configure Apache as in [LOCAL-APACHE-SETUP.md](LOCAL-APACHE-SETUP.md).
7. Run `npm run build` if assets are missing.

If this is a new empty machine and you do not need old encrypted data, a new `APP_KEY` from setup is correct.

## What not to restore into `public/`

Never copy `.env`, dumps, logs or `storage/app` into `public/`.
