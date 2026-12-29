<?php

use App\Modules\DesignSystem\Http\LocalOnly;
use App\Modules\DesignSystem\Http\ShowcaseController;
use Illuminate\Support\Facades\Route;

// Design review page. Never registered in production.
if (app()->environment('local', 'testing')) {
    Route::get('/dev/design-system', ShowcaseController::class)
        ->middleware(LocalOnly::class)
        ->name('dev.design-system');
}
