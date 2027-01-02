<?php

namespace App\Modules\Customers\Console;

use App\Models\User;
use App\Modules\Content\Services\AuditLogger;
use App\Modules\Customers\Enums\UserRole;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

final class CreateAdministratorCommand extends Command
{
    protected $signature = 'thulika:create-admin';

    protected $description = 'Create a local administrator. The password is typed with hidden input and is never stored in Git.';

    public function handle(AuditLogger $audit): int
    {
        if (! app()->environment('local', 'testing')) {
            $this->error('Administrator accounts can be created only in local development or testing.');

            return self::FAILURE;
        }

        $name = (string) $this->ask('Administrator name');
        $email = strtolower((string) $this->ask('Administrator email'));
        $password = (string) $this->secret('Password (hidden, at least 12 characters)');
        $confirm = (string) $this->secret('Confirm password');

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $confirm,
            ],
            [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:180', 'unique:users,email'],
                'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->role = UserRole::Owner;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();

        $audit->record($user, 'admin.created', $user, ['email' => $user->email]);
        $this->info('Administrator created. Sign in at /login and set up two-factor authentication.');

        return self::SUCCESS;
    }
}
