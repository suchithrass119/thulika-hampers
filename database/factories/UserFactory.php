<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Customers\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (User $user): void {
            if (! isset($user->role)) {
                $user->role = UserRole::Customer;
            }
            $user->is_active = $user->is_active ?? true;
        });
    }

    public function administrator(): static
    {
        return $this->afterMaking(function (User $user): void {
            $user->role = UserRole::Owner;
            $user->is_active = true;
        })->afterCreating(function (User $user): void {
            $user->role = UserRole::Owner;
            $user->is_active = true;
            $user->two_factor_secret = encrypt('TESTSECRETTESTSECRET');
            $user->two_factor_recovery_codes = encrypt(json_encode(['recovery-code-1']));
            $user->two_factor_confirmed_at = now();
            $user->save();
        });
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
