<?php

namespace App\Modules\DesignSystem;

enum M0042Design: string
{
    case DashboardH = 'dashboard-h';
    case DashboardI = 'dashboard-i';
    case DashboardJ = 'dashboard-j';

    public function letter(): string
    {
        return match ($this) {
            self::DashboardH => 'H',
            self::DashboardI => 'I',
            self::DashboardJ => 'J',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::DashboardH => 'Modern E-commerce Pro',
            self::DashboardI => 'Premium SaaS Analytics',
            self::DashboardJ => 'Luxury Business Intelligence',
        };
    }

    public function idea(): string
    {
        return match ($this) {
            self::DashboardH => 'A contemporary shop dashboard with KPI cards, charts and inventory attention.',
            self::DashboardI => 'An analytics-first layout with a chart band and compact operations lists.',
            self::DashboardJ => 'A luxury intelligence board with a KPI rail and stock rings.',
        };
    }

    /**
     * @return 'dev.m004-2.dashboard-h'|'dev.m004-2.dashboard-i'|'dev.m004-2.dashboard-j'
     */
    public function view(): string
    {
        return match ($this) {
            self::DashboardH => 'dev.m004-2.dashboard-h',
            self::DashboardI => 'dev.m004-2.dashboard-i',
            self::DashboardJ => 'dev.m004-2.dashboard-j',
        };
    }

    /** @return list<self> */
    public static function dashboards(): array
    {
        return [];
    }
}
