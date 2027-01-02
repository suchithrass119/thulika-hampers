<?php

namespace App\Modules\DesignSystem;

enum M0042Design: string
{
    case DashboardD = 'dashboard-d';
    case DashboardE = 'dashboard-e';
    case DashboardF = 'dashboard-f';
    case DashboardG = 'dashboard-g';

    public function letter(): string
    {
        return match ($this) {
            self::DashboardD => 'D',
            self::DashboardE => 'E',
            self::DashboardF => 'F',
            self::DashboardG => 'G',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::DashboardD => 'Premium Business Command Centre',
            self::DashboardE => 'Luxury Editorial Dashboard',
            self::DashboardF => 'Modern Bento Dashboard',
            self::DashboardG => 'Advanced Enterprise Dashboard',
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::DashboardD => 'A compact command centre with inventory tables and a low-stock watch.',
            self::DashboardE => 'A magazine layout with catalogue photography and editorial statistics.',
            self::DashboardF => 'A modular bento grid with inventory tabs and product previews.',
            self::DashboardG => 'An information-rich operations board for everyday catalogue work.',
        };
    }

    public function isLogin(): bool
    {
        return false;
    }

    /**
     * @return 'dev.m004-2.dashboard-d'|'dev.m004-2.dashboard-e'|'dev.m004-2.dashboard-f'|'dev.m004-2.dashboard-g'
     */
    public function view(): string
    {
        return match ($this) {
            self::DashboardD => 'dev.m004-2.dashboard-d',
            self::DashboardE => 'dev.m004-2.dashboard-e',
            self::DashboardF => 'dev.m004-2.dashboard-f',
            self::DashboardG => 'dev.m004-2.dashboard-g',
        };
    }

    /** @return list<self> */
    public static function dashboards(): array
    {
        return [self::DashboardD, self::DashboardE, self::DashboardF, self::DashboardG];
    }
}
