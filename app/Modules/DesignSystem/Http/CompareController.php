<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\DesignSystem\Concept;
use Illuminate\Contracts\View\View;

final class CompareController
{
    public function __invoke(): View
    {
        return view('dev.concepts.compare', ['concepts' => Concept::cases()]);
    }
}
