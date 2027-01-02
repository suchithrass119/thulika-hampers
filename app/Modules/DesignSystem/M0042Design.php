<?php

namespace App\Modules\DesignSystem;

enum M0042Design: string
{
    case LoginA = 'login-a';
    case LoginB = 'login-b';
    case LoginC = 'login-c';
    case DashboardA = 'dashboard-a';
    case DashboardB = 'dashboard-b';
    case DashboardC = 'dashboard-c';

    public function letter(): string
    {
        return match ($this) {
            self::LoginA, self::DashboardA => 'A',
            self::LoginB, self::DashboardB => 'B',
            self::LoginC, self::DashboardC => 'C',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::LoginA => 'Luxury Split Screen',
            self::LoginB => 'Royal Burgundy',
            self::LoginC => 'Modern Minimalist',
            self::DashboardA => 'Executive Professional',
            self::DashboardB => 'Luxury Business',
            self::DashboardC => 'Modern Business Analytics',
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::LoginA => 'A full-screen gift photograph beside a warm ivory sign-in panel.',
            self::LoginB => 'A deep burgundy field with a centred champagne-edged card.',
            self::LoginC => 'A quiet ivory page, generous space and a minimal sign-in card.',
            self::DashboardA => 'A structured operations dashboard with compact catalogue figures.',
            self::DashboardB => 'A premium business dashboard with photography and a welcome banner.',
            self::DashboardC => 'A data-led catalogue dashboard with CSS and SVG charts.',
        };
    }

    public function isLogin(): bool
    {
        return str_starts_with($this->value, 'login-');
    }

    /**
     * @return 'dev.m004-2.login-a'|'dev.m004-2.login-b'|'dev.m004-2.login-c'|'dev.m004-2.dashboard-a'|'dev.m004-2.dashboard-b'|'dev.m004-2.dashboard-c'
     */
    public function view(): string
    {
        return match ($this) {
            self::LoginA => 'dev.m004-2.login-a',
            self::LoginB => 'dev.m004-2.login-b',
            self::LoginC => 'dev.m004-2.login-c',
            self::DashboardA => 'dev.m004-2.dashboard-a',
            self::DashboardB => 'dev.m004-2.dashboard-b',
            self::DashboardC => 'dev.m004-2.dashboard-c',
        };
    }

    /** @return list<self> */
    public static function logins(): array
    {
        return [self::LoginA, self::LoginB, self::LoginC];
    }

    /** @return list<self> */
    public static function dashboards(): array
    {
        return [self::DashboardA, self::DashboardB, self::DashboardC];
    }
}
