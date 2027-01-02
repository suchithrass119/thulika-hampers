<?php

declare(strict_types=1);

/**
 * Create a disposable local administrator for M004.2 browser review.
 * Writes credentials only to a mode-0600 file. Does not print secrets.
 */

use App\Models\User;
use App\Modules\Customers\Enums\UserRole;
use Illuminate\Contracts\Console\Kernel;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\RecoveryCode;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! app()->environment('local')) {
    fwrite(STDERR, "Disposable preview administrators can be created only in local development.\n");
    exit(1);
}

$email = 'm0042-preview-'.bin2hex(random_bytes(4)).'@example.test';
$password = 'M42-'.bin2hex(random_bytes(8)).'-Aa1!';
$recovery = RecoveryCode::generate();

$user = new User;
$user->name = 'M0042 Preview Admin';
$user->email = $email;
$user->password = $password;
$user->role = UserRole::Owner;
$user->is_active = true;
$user->email_verified_at = now();
$user->save();

$user->two_factor_secret = encrypt(app(TwoFactorAuthenticationProvider::class)->generateSecretKey());
$user->two_factor_recovery_codes = encrypt(json_encode([$recovery, RecoveryCode::generate(), RecoveryCode::generate()]));
$user->two_factor_confirmed_at = now();
$user->save();

$path = '/tmp/thulika-m0042-browser.env';
$written = file_put_contents($path, "ADMIN_EMAIL={$email}\nADMIN_PASSWORD={$password}\nADMIN_RECOVERY={$recovery}\nADMIN_ID={$user->id}\n");
chmod($path, 0600);

if ($written === false) {
    fwrite(STDERR, "Could not write the private browser credential file.\n");
    exit(1);
}

fwrite(STDOUT, "Disposable preview administrator ready.\n");
