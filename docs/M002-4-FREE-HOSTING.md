# M002.4: Zero-cost public demonstration on InfinityFree

Updated on 1 January 2027 after the owner approved automated upload. The static demonstration has not been uploaded yet.

Intended address: [https://thulikahampers.gt.tc](https://thulikahampers.gt.tc)

Budget: ₹0. No domain, paid plan or subscription is required for this demonstration.

## Status

This milestone prepares a static demonstration of the current design work. It does not choose a design, and it does not start M003.

| Item | Result |
| --- | --- |
| Designs included | A, B, C, D, E and F |
| Design G | Not implemented, so it is not in the package |
| Chosen approach | Option 1, static public demonstration export |
| Full Laravel on InfinityFree | Unsuitable for this project |
| Local Laravel application | Unchanged as the development shop |
| Local Apache | Still `http://thulika.localhost`, local only |
| Ubuntu Apache exposed to the internet | No |
| Port forwarding or public tunnel | No |
| Account | Already active. No new account was created |
| Files uploaded | No. Outbound FTP port 21 timed out from this Ubuntu machine |
| Hosting credentials in source | None. The FTP password was not requested, because encrypted FTP could not be confirmed |
| Live site today | InfinityFree placeholder page in `/htdocs` |
| FTP host | `ftpupload.net` resolves to `185.27.134.11`. The website IP `185.27.134.127` is not the FTP server |

## Two deployment options

### Option 1: Static public demonstration export

The Laravel application renders the current comparison page, homepage previews and original A–C showcases on the local machine. The export then writes HTML, CSS, JavaScript, fonts and images into an ignored folder.

This is the chosen approach for the current milestone. The website is still under development. The demonstration shows the designs without running PHP, MySQL or Laravel on the public host.

The package uses sample products, sample prices and sample testimonials. Every page carries this notice:

> Demonstration only. Sample products and prices. No registration, checkout, payment or order submission.

Bag, wishlist and search stay in the browser. There is no checkout page, no registration form and no order submission.

### Option 2: Full Laravel deployment

InfinityFree can run PHP and MySQL. A full Laravel shop still cannot meet this project's public-directory isolation rules there.

InfinityFree always serves the account from `htdocs`. That document root cannot be pointed at Laravel's `public/` folder. The host's own Laravel guide therefore places the whole application, including `.env`, inside `htdocs` and relies on rewrite rules to hide private files. A missing, edited or ignored `.htaccess` would expose application code, logs and credentials.

Other limits also make a real shop unsuitable on this host:

- No SSH, so Artisan, Composer and migrations cannot be run on the server.
- No cron jobs and no queue workers.
- Strict file-count, CPU and daily-hit limits.
- PHP files larger than 1 MB are deleted after upload.
- Shared free hosting is not a production shop environment.

Weakening Laravel security to fit those limits is not allowed. Full Laravel deployment on InfinityFree is marked unsuitable. The static demonstration continues.

## InfinityFree compatibility assessment

Checked against InfinityFree's public site and staff knowledge base on 1 January 2027.

| Requirement | Assessment |
| --- | --- |
| ₹0 hosting and a free subdomain | Compatible. No credit card is required. |
| `gt.tc` subdomain | `thulikahampers.gt.tc` is active and currently shows the InfinityFree placeholder. |
| Document root `htdocs` | Compatible with a static site. Upload the exported files into `htdocs`, not the ZIP itself. |
| Static HTML, CSS, JavaScript, fonts and images | Compatible. |
| `.htaccess` | Supported. The exported file is 954 bytes. |
| HTTPS on a free subdomain | Compatible. InfinityFree applies a system-wide certificate. Use the address without `www`. |
| Current package size, about 23 MB unpacked | Compatible with the 5 GB disk allowance. |
| File-size limits | The current package stays inside them. HTML and JavaScript are under 1 MB. Other files are under 10 MB. |
| ZIP of about 21 MB | Useful as a local archive. InfinityFree deletes files larger than 10 MB, so the ZIP cannot be uploaded as one file. Extract it locally, then upload the contents. |
| Real customer accounts, checkout or payments | Not included, and not suitable for this free demonstration. |

## Free hosting limitations

These limits come from InfinityFree's published pages and knowledge base. They can change.

- 5 GB disk space.
- Bandwidth is described as unlimited, with a published daily hit cap of 50,000. A hit is one file request, not one visit.
- HTML, PHP and JavaScript files: 1 MB each. Larger files are deleted after upload.
- `.htaccess`: the knowledge base lists 10 kB. A later staff reply mentioned 1 kB. This package stays under 1 kB.
- Other files, including images and ZIP archives: 10 MB.
- No email accounts.
- No cron jobs.
- No SSH or shell access.
- One FTP account.
- Free accounts need a few visits every 30 days to stay active.
- `www.thulikahampers.gt.tc` is not covered by the free subdomain certificate.
- Custom SSL certificates cannot be installed on free subdomains.
- HTTPS is available, but it is not forced unless the site redirects to it.

This host is for a design demonstration only. It is not the future production shop.

## What the package contains

Generated folder: `deploy/infinityfree`

Local archive: `deploy/thulikahampers-infinityfree.zip`

Both paths are ignored by Git.

The package includes:

- Comparison page at `/`
- Homepage previews for A–F at `/preview/{concept}/`
- The same previews without the design switcher at `/preview/{concept}/clean/`
- Original A–C showcases at `/showcase/{direction}/`, including logo variants
- Compiled CSS and JavaScript
- Local fonts
- Licensed and prepared product images
- Animations already present in the previews
- Responsive layouts
- Working links between the comparison page and the previews
- `robots.txt` and `noindex` so the unfinished demonstration is not offered as a finished shop

The package does not include `.env`, `.env.testing`, database credentials, application keys, database dumps, customer data, Git metadata, internal documentation, server logs or Laravel source files.

## Repeatable export

Ubuntu or Windows, from the project folder:

```bash
npm run build
php scripts/export-static-demo.php
```

Windows PowerShell uses the same two commands.

The script:

1. Renders the current local design pages.
2. Rewrites local addresses to root-relative paths.
3. Adds the demonstration notice.
4. Copies compiled assets, fonts and images.
5. Writes a static `.htaccess` for `htdocs`.
6. Refuses the export if it finds localhost addresses, Laravel routes, secrets, PHP files or oversized files.
7. Writes the ZIP.
8. Publishes nothing.

Needs PHP with the `zip` extension. On Windows that extension is usually enabled in XAMPP or Laragon.

After a successful run, review `deploy/infinityfree` locally before any upload. A local-only preview can use:

```bash
php -S 127.0.0.1:8088 -t deploy/infinityfree
```

Open `http://127.0.0.1:8088/`. Bind the preview to `127.0.0.1` only. Do not open a public tunnel.

## Account creation

Do this only after you approve publication. Do not buy a domain or a paid plan.

1. Open [https://dash.infinityfree.com/](https://dash.infinityfree.com/) and choose Sign up.
2. Register with an email address, Google or GitHub. InfinityFree currently requires no credit card.
3. Verify the email if asked.
4. Sign in to the client area.
5. Do not store the InfinityFree password, hosting password or FTP password in this repository, in `.env`, or in chat logs you intend to keep with the source.

## Free subdomain configuration

1. In the client area, create a free hosting account.
2. Choose the free plan.
3. Choose a free subdomain.
4. Enter `thulikahampers` and select `gt.tc`.
5. Check availability. If the name is taken, stop and choose another name with the owner. Do not silently switch.
6. Finish account creation and wait until the account is active.
7. Confirm that the website directory for this domain is `htdocs`.
8. Use `https://thulikahampers.gt.tc` without `www`.

## SSL configuration

1. Free InfinityFree subdomains receive HTTPS automatically. There is no certificate to buy or install.
2. After the files are uploaded, open `https://thulikahampers.gt.tc/` and confirm the browser shows a valid certificate for that exact name.
3. Also open `http://thulikahampers.gt.tc/`. The exported `.htaccess` redirects visitors to HTTPS, using InfinityFree's recommended rewrite rules.
4. If HTTPS fails, remove the rewrite block from `htdocs/.htaccess` until the certificate works. Do not leave a broken redirect in place.
5. Do not enable HSTS until HTTPS has been verified on this host.
6. Do not use `https://www.thulikahampers.gt.tc`. That name is not covered by the free certificate.

## Automated deployment

Use free tools already present on the machine. Do not install a paid client.

Ubuntu:

```bash
./scripts/deploy-infinityfree.sh
```

Windows PowerShell:

```powershell
.\scripts\deploy-infinityfree.ps1
```

The scripts:

1. Keep a copy of the current local package in `deploy/rollback-previous`, if one exists.
2. Run `npm run build`.
3. Run `php scripts/export-static-demo.php`.
4. Scan the package and refuse PHP, `.env`, Git metadata, ZIP files, secrets, localhost addresses and oversized files.
5. Check that `ftpupload.net:21` accepts explicit FTPS. Plain FTP is refused.
6. Ask for the FTP username and a hidden FTP password in the local terminal.
7. Upload over explicit FTPS only. Plain FTP is refused.
8. Retry a failed file up to four times and print progress.
9. Compare remote file sizes with the local package.
10. Leave unrelated remote files in place.
11. Check the public HTTPS pages.

The password is typed with hidden input. It is passed to PHP on standard input. It is not stored in Git, `.env`, a log file or a command-line argument.

Default connection values, which must still be confirmed in the InfinityFree **FTP Details** panel:

| Setting | Value |
| --- | --- |
| Hostname | `ftpupload.net` |
| Port | `21` |
| Encryption | Explicit FTP over TLS |
| Remote directory | `/htdocs/` |
| Website | `https://thulikahampers.gt.tc` |

SFTP is not available on InfinityFree free hosting. Implicit FTPS is not used.

On 1 January 2027 this Ubuntu machine resolved `ftpupload.net` to `185.27.134.11`. A later recheck used the owner-supplied FTP username, hostname, port and `/htdocs/` destination. TCP connections to port 21 still timed out for `ftpupload.net`, `ftp.infinityfree.com`, `ftp.epizy.com`, the FTP IP and the website IP. Port 21 to another public host also timed out. HTTPS to the demonstration domain worked, and ports 80 and 443 on the FTP IP were reachable. The FTP password was therefore not requested, and no files were uploaded. The website IP must not be used as the FTP hostname, because the FTPS certificate is issued for `ftpupload.net`.

If a later run reports the same timeout, the local network or firewall is blocking outbound FTP. Do not fall back to unencrypted FTP. Run the script from a network that allows outbound port 21, or use the InfinityFree File Manager after signing in yourself. Do not paste the password into chat or the repository.

## File upload instructions

Upload the contents of `deploy/infinityfree`, or the extracted ZIP contents. Do not upload:

- the Laravel project
- `.env` or `.env.testing`
- `docs/`
- `deploy/thulikahampers-infinityfree.zip` as a file to keep on the server

InfinityFree cannot keep that ZIP, because it is larger than 10 MB.

### Preferred method: extract locally, then FTP

1. Extract `deploy/thulikahampers-infinityfree.zip` on your computer.
2. In the InfinityFree client area, open the account and read **FTP Details**. Use the hostname, username and password shown there. Do not copy those values into the repository.
3. Connect with an FTP client such as FileZilla. InfinityFree's FTP guide currently lists the hostname `ftpupload.net`; always prefer the hostname in FTP Details if it differs.
4. Open the remote `htdocs` folder. If a default `index2.html` or similar placeholder is present, remove it.
5. Upload every extracted file and folder into `htdocs`, including hidden files. The remote root must contain `index.html`, `.htaccess`, `preview`, `showcase`, `build`, `brand`, `images` and `demo`.
6. Show hidden files in the FTP client so `.htaccess` is uploaded.
7. Wait until the transfer finishes. Then open the HTTPS address and follow the security checklist below.

### File Manager

The online File Manager can upload smaller files. It is a poor fit for this package, and it cannot keep the 21 MB ZIP. Use FTP for the full upload.

## Deployment update procedure

1. Change the Laravel designs locally.
2. Run `npm run build`.
3. Run `php scripts/export-static-demo.php`.
4. Review the new package locally.
5. After approval, upload the new `htdocs` contents over the previous demonstration files.
6. Recheck the HTTPS pages, assets and demonstration notice.
7. Keep a copy of the previous extracted package until the new upload is confirmed.

## Rollback procedure

1. The Ubuntu and Windows deploy scripts copy the previous local package to `deploy/rollback-previous` before rebuilding.
2. To restore that package, run `./scripts/deploy-infinityfree.sh --rollback` or `.\scripts\deploy-infinityfree.ps1 -Rollback`.
3. The rollback upload replaces the demonstration files. It does not delete unrelated remote files.
4. If the demonstration must disappear, delete only the uploaded demonstration files from `htdocs`, or restore the InfinityFree placeholder.
5. Local development at `http://thulika.localhost` is independent of InfinityFree and does not need to change.

## Security verification checklist

Run this after any approved upload. Record the results. Do not treat a working homepage as a complete security review.

- [ ] `https://thulikahampers.gt.tc/` shows the comparison page and the demonstration notice.
- [ ] The certificate is valid for `thulikahampers.gt.tc`, without `www`.
- [ ] `http://thulikahampers.gt.tc/` redirects to HTTPS.
- [ ] Designs A–F open from the comparison page.
- [ ] CSS, JavaScript, fonts and images load. No missing-file icons.
- [ ] Phone-width and desktop layouts still work.
- [ ] Page source contains no `thulika.localhost`, `127.0.0.1` or `/dev/design-system`.
- [ ] `/.env`, `/.git/config`, `/artisan` and `/index.php` are not served as application files.
- [ ] No registration, checkout, payment or order form submits data.
- [ ] The local Ubuntu Apache site remains unreachable from the public internet.
- [ ] No InfinityFree password is stored in Git.
- [ ] HSTS stays off until HTTPS has been verified.

If any item fails, take the demonstration offline or restore the previous package. Do not weaken local Laravel security to fix a hosting problem.

## Migration to paid Laravel hosting later

When the shop is ready for real customers, leave InfinityFree and use hosting that can meet the release gate in `docs/SECURITY-CHECKLIST.md`.

1. Choose a host that can serve only Laravel's `public/` folder, run a security-supported PHP version, and keep `.env` outside the web root.
2. Keep InfinityFree as a static design demonstration only, or take it down.
3. Point a purchased domain at the new host. Do not reuse free-hosting shortcuts.
4. Deploy Laravel with `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, and the project's security headers.
5. Use restricted database accounts. Never use a root database user.
6. Recreate mail, backups, queues and scheduled tasks on the paid host. InfinityFree cannot provide those for a real shop.
7. Complete the production release checklist before taking orders.

Until that later move, this demonstration must not collect customer data or money.

## What was not done

- No new InfinityFree account was created.
- No files were uploaded, because outbound FTP port 21 timed out from this machine.
- The FTP password was not requested or stored.
- Design G was not invented for this package.
- M003 was not started.
- No design was chosen.
- Windows deployment was not run.
- The six design pages are not yet on the public host. The live address still shows the InfinityFree placeholder.
