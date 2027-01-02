<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Laravel\Fortify\RecoveryCode;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! app()->environment('local')) {
    fwrite(STDERR, "Recovery refresh is local only.\n");
    exit(1);
}

$path = '/tmp/thulika-m0042-browser.env';
$values = [];
foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    [$key, $value] = explode('=', $line, 2);
    $values[$key] = $value;
}

$user = User::query()->find($values['ADMIN_ID'] ?? 0);
if (! $user instanceof User) {
    fwrite(STDERR, "Disposable preview administrator was not found.\n");
    exit(1);
}

$recovery = RecoveryCode::generate();
$user->two_factor_recovery_codes = encrypt(json_encode([$recovery, RecoveryCode::generate(), RecoveryCode::generate()]));
$user->save();

$values['ADMIN_RECOVERY'] = $recovery;
$lines = [];
foreach ($values as $key => $value) {
    $lines[] = $key.'='.$value;
}
file_put_contents($path, implode("\n", $lines)."\n");
chmod($path, 0600);
fwrite(STDOUT, "Recovery code refreshed.\n");
