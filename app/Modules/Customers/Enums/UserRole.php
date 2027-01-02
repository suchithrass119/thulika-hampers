<?php

namespace App\Modules\Customers\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Staff = 'staff';
    case Manager = 'manager';
    case Owner = 'owner';

    public function isAdministrator(): bool
    {
        return $this !== self::Customer;
    }
}
