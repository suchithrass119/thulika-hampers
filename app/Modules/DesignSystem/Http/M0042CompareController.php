<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\DesignSystem\M0042Design;
use Illuminate\Contracts\View\View;

final class M0042CompareController
{
    public function __invoke(): View
    {
        return view('dev.m004-2.compare', [
            'logins' => M0042Design::logins(),
            'dashboards' => M0042Design::dashboards(),
        ]);
    }
}
