<?php

namespace App\Modules\Content\Services;

use App\Models\User;
use App\Modules\Content\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

final class AuditLogger
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function record(?User $user, string $action, ?Model $subject = null, array $properties = []): void
    {
        $log = new AuditLog;
        $log->user_id = $user?->id;
        $log->action = $action;
        $log->subject_type = $subject !== null ? $subject::class : null;
        $log->subject_id = $subject?->getKey();
        $log->properties = $this->safeProperties($properties);
        $log->ip_address = request()->ip();
        $log->save();
    }

    /**
     * @param  array<string, mixed>  $properties
     * @return array<string, mixed>
     */
    private function safeProperties(array $properties): array
    {
        unset($properties['password'], $properties['password_confirmation'], $properties['two_factor_secret'], $properties['two_factor_recovery_codes']);

        return $properties;
    }
}
