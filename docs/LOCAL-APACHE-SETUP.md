# Local Apache setup

The permanent local address is `http://thulika.localhost`. Apache serves only the Laravel `public` directory. The project root, `.env`, Git files and storage stay unreachable.

Do not point Apache at the project root. Do not open the site to other devices. Do not change unrelated virtual hosts.

System changes need the owner's approval. Back up every file you edit.

## Hostname

On many current systems, `thulika.localhost` already resolves to this computer. Check:

```bash
getent hosts thulika.localhost
```

On Windows:

```powershell
ping thulika.localhost
```

If the name does not resolve, add only this line:

Ubuntu: `/etc/hosts`

```text
127.0.0.1 thulika.localhost
```

Windows: `C:\Windows\System32\drivers\etc\hosts`

```text
127.0.0.1 thulika.localhost
```

Leave every other hosts entry unchanged.

## Ubuntu

Required modules: `rewrite`, and the existing PHP 8.2 module. `headers` is optional because Laravel already sends security headers.

The project may sit under `/var/www/html`, which is the default Apache document root. Enable the deny rule **before** relaxing folder permissions.

1. Render both files. This prints configuration and changes nothing:

```bash
bash scripts/ubuntu/render-apache-vhost.sh --deny
bash scripts/ubuntu/render-apache-vhost.sh
```

2. After approval, install the deny file as `/etc/apache2/conf-available/thulika-deny-default.conf` and enable it.
3. Enable rewrite if it is off: `sudo a2enmod rewrite`
4. Install the site as `/etc/apache2/sites-available/thulika.localhost.conf` and enable it.
5. Test: `sudo apache2ctl configtest`
6. Reload: `sudo systemctl reload apache2`
7. Only then allow Apache to traverse the project folder.

On this machine the project folder kept setgid and moved from `2700` to `2750`. `.env` moved from `600` to `640` so PHP can read it. Source files are not group-writable. `storage/` and `bootstrap/cache/` stay group-writable. Never use `chmod 777`.

Keep `/etc/apache2/sites-enabled/000-default.conf`. Other sites under `/var/www/html` stay on `http://localhost`. phpMyAdmin and phpPgAdmin stay on their localhost URLs and are refused on `thulika.localhost`.

### Ubuntu rollback

```bash
sudo a2dissite thulika.localhost.conf
sudo a2disconf thulika-deny-default
sudo rm -f /etc/apache2/sites-available/thulika.localhost.conf
sudo rm -f /etc/apache2/conf-available/thulika-deny-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

Restore exact original ownership and modes from the M002.2 report: project `keltron:www-data` `2700`, `.env` `keltron:www-data` `600`. The source-mode snapshot restores `2775`/`664` on application files; it was taken after the folder became `2750`, so still apply `2700` and `600` afterwards. There were no ACLs. Leave `rewrite` enabled if other sites need it. Do not change other websites.

## Windows XAMPP

1. Enable `mod_rewrite` in `httpd.conf` if it is commented out.
2. Enable the virtual host include: `Include conf/extra/httpd-vhosts.conf`
3. Render the site:

```powershell
powershell -NoProfile -File .\scripts\windows\render-apache-vhost.ps1 -Stack xampp
```

4. Save the output and include that file from `httpd-vhosts.conf`. Keep the existing localhost host.
5. Check the config with XAMPP's Apache test, then restart Apache from the XAMPP window.

Logs go to XAMPP's `logs/thulika-access.log` and `logs/thulika-error.log`.

Rollback: remove the Include line, restore the backup of `httpd-vhosts.conf`, restart Apache.

## Windows Laragon

1. Render:

```powershell
powershell -NoProfile -File .\scripts\windows\render-apache-vhost.ps1 -Stack laragon
```

2. Save the file in Laragon's Apache sites folder, without replacing Laragon's automatic sites.
3. Reload Apache from Laragon.

Rollback: delete only the Thulika site file and reload Apache.

## Laravel URL

In `.env`:

```text
APP_URL=http://thulika.localhost
```

Keep the existing `APP_KEY` and database settings. Local HTTP is for development only. Production requires HTTPS.

## Checks after reload

- `http://thulika.localhost` shows the shop
- `http://localhost` still shows the previous default site
- `http://thulika.localhost/.env` is refused
- CSS, JavaScript, fonts and images load without `npm run dev`
- The site still works after the terminal is closed

## Sensitive files

The virtual host denies the project root and common secret files. After enabling it, request at least:

- `/.env`
- `/.git/config`
- `/composer.json`
- `/storage/logs/laravel.log`
- `/setup.sh`

Each must fail. A 403 or 404 is acceptable. A 200 with file contents is not.

## Another device

`Require local` allows only this computer. From another device on the same network:

1. Open this computer's LAN address on port 80. Expect the default site or a refusal, not Thulika source files.
2. Request `/thulika/.env` on that address. Expect 403 or no file contents.
3. If you add a temporary hosts entry for `thulika.localhost` pointing at this computer, expect 403.

Do not open the site to other devices. Remove any temporary hosts entry afterwards.

## After a reboot

Do not restart unless you choose to. After a manual reboot, confirm Apache and MySQL are active, then open `http://thulika.localhost/`. Details are in [M002-2-LOCAL-ENVIRONMENT-REPORT.md](M002-2-LOCAL-ENVIRONMENT-REPORT.md).
