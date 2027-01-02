#!/usr/bin/env php
<?php

/**
 * Uploads the scanned static demonstration package to InfinityFree over FTPS.
 * The password is read from a hidden prompt or from stdin. It is never printed.
 *
 *   php scripts/deploy-infinityfree.php
 *   php scripts/deploy-infinityfree.php --password-stdin
 *   php scripts/deploy-infinityfree.php --probe-only
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$package = $root.'/deploy/infinityfree';
$passwordFromStdin = in_array('--password-stdin', $argv, true);
$probeOnly = in_array('--probe-only', $argv, true);

$host = getenv('INFINITYFREE_FTP_HOST') ?: 'ftpupload.net';
$port = (int) (getenv('INFINITYFREE_FTP_PORT') ?: '21');
$remoteRoot = trim(getenv('INFINITYFREE_FTP_REMOTE') ?: 'htdocs', '/');
$username = getenv('INFINITYFREE_FTP_USER') ?: '';

if (! preg_match('/^[A-Za-z0-9.-]+$/', $host) || $port < 1 || $port > 65535) {
    fwrite(STDERR, "error: FTP host or port is invalid\n");
    exit(1);
}

if (! preg_match('/^[A-Za-z0-9._\/-]+$/', $remoteRoot)) {
    fwrite(STDERR, "error: remote directory is invalid\n");
    exit(1);
}

if (! extension_loaded('curl')) {
    fwrite(STDERR, "error: the PHP curl extension is required\n");
    exit(1);
}

if (! $probeOnly) {
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/scripts/scan-static-demo.php').' '.escapeshellarg($package), $scanStatus);
    if ($scanStatus !== 0) {
        fwrite(STDERR, "error: package scan failed; nothing was uploaded\n");
        exit(1);
    }
}

fwrite(STDOUT, "Checking explicit FTPS on {$host}:{$port}\n");
probeFtps($host, $port);

if ($probeOnly) {
    exit(0);
}

if ($username === '') {
    $username = promptVisible('FTP username from InfinityFree FTP Details: ');
}

if ($username === '' || ! preg_match('/^[A-Za-z0-9._-]+$/', $username)) {
    fwrite(STDERR, "error: FTP username is missing or invalid\n");
    exit(1);
}

$password = $passwordFromStdin ? readPasswordFromStdin() : promptHidden('FTP password (hidden): ');

if ($password === '') {
    fwrite(STDERR, "error: FTP password was empty\n");
    exit(1);
}

$files = listPackageFiles($package);
fwrite(STDOUT, 'Uploading '.count($files)." files to /{$remoteRoot}/ with explicit FTPS. Unrelated remote files will be left in place.\n");

$uploaded = 0;
foreach ($files as $index => $relative) {
    $local = $package.'/'.$relative;
    $remote = $remoteRoot.'/'.$relative;
    $attempt = 0;
    $ok = false;
    $lastError = '';

    while ($attempt < 4 && ! $ok) {
        $attempt++;
        try {
            uploadFile($host, $port, $username, $password, $local, $remote);
            $ok = true;
        } catch (Throwable $exception) {
            $lastError = $exception->getMessage();
            fwrite(STDOUT, '  retry '.$attempt.' for '.$relative."\n");
            sleep($attempt);
        }
    }

    if (! $ok) {
        unset($password);
        fwrite(STDERR, "error: upload failed for {$relative}: {$lastError}\n");
        exit(1);
    }

    $uploaded++;
    fwrite(STDOUT, sprintf("[%d/%d] %s\n", $index + 1, count($files), $relative));
}

fwrite(STDOUT, "Verifying uploaded file sizes\n");
$mismatches = [];
foreach ($files as $relative) {
    $localSize = filesize($package.'/'.$relative);
    $remoteSize = remoteSize($host, $port, $username, $password, $remoteRoot.'/'.$relative);
    if ($remoteSize !== $localSize) {
        $mismatches[] = $relative.' local='.$localSize.' remote='.($remoteSize ?? 'missing');
    }
}

unset($password);

if ($mismatches !== []) {
    fwrite(STDERR, "error: remote size check failed:\n- ".implode("\n- ", array_slice($mismatches, 0, 20))."\n");
    exit(1);
}

fwrite(STDOUT, "Upload verified for {$uploaded} files.\n");
fwrite(STDOUT, "Unrelated remote files were not deleted.\n");

function promptVisible(string $prompt): string
{
    fwrite(STDOUT, $prompt);
    $line = fgets(STDIN);

    return $line === false ? '' : trim($line);
}

function promptHidden(string $prompt): string
{
    if (! stream_isatty(STDIN)) {
        fwrite(STDERR, "error: run this script in a local terminal so the password can be typed with hidden input\n");
        exit(1);
    }

    fwrite(STDOUT, $prompt);

    if (PHP_OS_FAMILY === 'Windows') {
        $password = '';
        while (true) {
            $char = fgetc(STDIN);
            if ($char === false || $char === "\n" || $char === "\r") {
                break;
            }
            if ($char === "\x08" || $char === "\x7F") {
                $password = substr($password, 0, -1);

                continue;
            }
            $password .= $char;
        }
        fwrite(STDOUT, "\n");

        return $password;
    }

    system('stty -echo');
    $line = fgets(STDIN);
    system('stty echo');
    fwrite(STDOUT, "\n");

    return $line === false ? '' : rtrim($line, "\r\n");
}

function readPasswordFromStdin(): string
{
    $line = fgets(STDIN);

    return $line === false ? '' : rtrim($line, "\r\n");
}

function probeFtps(string $host, int $port): void
{
    $errno = 0;
    $error = '';
    $socket = @fsockopen(resolveFtpIpv4($host), $port, $errno, $error, 20);
    if ($socket === false) {
        fwrite(STDERR, "error: could not connect to {$host}:{$port} ({$error})\n");
        fwrite(STDERR, "Explicit FTPS on port 21 is required. Plain FTP will not be used.\n");
        exit(1);
    }

    stream_set_timeout($socket, 15);
    $greeting = '';
    while (! feof($socket)) {
        $line = fgets($socket);
        if ($line === false) {
            break;
        }
        $greeting .= $line;
        if (preg_match('/^\d{3} /', $line) === 1) {
            break;
        }
    }

    fwrite($socket, "AUTH TLS\r\n");
    $auth = fgets($socket) ?: '';
    fclose($socket);

    if (! str_starts_with($auth, '234')) {
        fwrite(STDERR, "error: the FTP server did not accept AUTH TLS\n");
        fwrite(STDERR, "Refusing to continue with unencrypted FTP.\n");
        exit(1);
    }

    fwrite(STDOUT, "Explicit FTPS is available.\n");
}

/**
 * @return list<string>
 */
function listPackageFiles(string $package): array
{
    $files = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($package, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $files[] = str_replace('\\', '/', substr($file->getPathname(), strlen($package) + 1));
        }
    }

    sort($files);

    return $files;
}

function uploadFile(string $host, int $port, string $username, string $password, string $local, string $remote): void
{
    $handle = fopen($local, 'rb');
    if ($handle === false) {
        throw new RuntimeException('could not read local file');
    }

    $curl = curl_init(ftpUrl($host, $port, $remote));
    if ($curl === false) {
        fclose($handle);
        throw new RuntimeException('could not start FTPS upload');
    }

    curl_setopt_array($curl, ftpsOptions($username, $password) + [
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILE => $handle,
        CURLOPT_INFILESIZE => filesize($local),
        CURLOPT_FTP_CREATE_MISSING_DIRS => CURLFTP_CREATE_DIR_RETRY,
    ]);

    $ok = curl_exec($curl);
    $error = curl_error($curl);
    $errno = curl_errno($curl);
    $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);
    fclose($handle);

    if ($ok === false) {
        $detail = $error !== '' ? $error : 'FTPS upload failed';
        throw new RuntimeException($detail.' (curl '.$errno.', FTP '.$code.')');
    }

    if ($code >= 400) {
        throw new RuntimeException('FTPS upload returned '.$code);
    }
}

function remoteSize(string $host, int $port, string $username, string $password, string $remote): ?int
{
    $curl = curl_init(ftpUrl($host, $port, $remote));
    if ($curl === false) {
        return null;
    }

    curl_setopt_array($curl, ftpsOptions($username, $password) + [
        CURLOPT_NOBODY => true,
        CURLOPT_HEADER => true,
    ]);

    $ok = curl_exec($curl);
    $size = curl_getinfo($curl, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    curl_close($curl);

    if ($ok === false || ! is_numeric($size) || (float) $size < 0) {
        return null;
    }

    return (int) $size;
}

/**
 * @return array<int, mixed>
 */
function ftpsOptions(string $username, string $password): array
{
    return [
        CURLOPT_USERNAME => $username,
        CURLOPT_PASSWORD => $password,
        CURLOPT_USE_SSL => CURLUSESSL_ALL,
        CURLOPT_FTPSSLAUTH => CURLFTPAUTH_TLS,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        CURLOPT_FTP_USE_EPSV => false,
        CURLOPT_FTP_SKIP_PASV_IP => true,
        CURLOPT_CONNECTTIMEOUT => 25,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_RETURNTRANSFER => true,
    ];
}

function resolveFtpIpv4(string $host): string
{
    $records = dns_get_record($host, DNS_A);
    if (is_array($records)) {
        foreach ($records as $record) {
            if (($record['type'] ?? '') === 'A' && isset($record['ip']) && filter_var($record['ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return $record['ip'];
            }
        }
    }

    $fallback = gethostbyname($host);
    if (filter_var($fallback, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return $fallback;
    }

    return $host;
}

function ftpUrl(string $host, int $port, string $remote): string
{
    $segments = array_map('rawurlencode', explode('/', str_replace('\\', '/', $remote)));

    return 'ftp://'.$host.':'.$port.'/'.implode('/', $segments);
}
