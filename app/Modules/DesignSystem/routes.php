<?php

use App\Modules\DesignSystem\Concept;
use App\Modules\DesignSystem\Http\CompareController;
use App\Modules\DesignSystem\Http\LocalAdminPreview;
use App\Modules\DesignSystem\Http\LocalOnly;
use App\Modules\DesignSystem\Http\M0042CompareController;
use App\Modules\DesignSystem\Http\M0042DashboardPreviewController;
use App\Modules\DesignSystem\Http\M0042LoginPreviewController;
use App\Modules\DesignSystem\Http\PreviewController;
use App\Modules\DesignSystem\Http\ShowcaseController;
use App\Modules\DesignSystem\M0042Design;
use Illuminate\Support\Facades\Route;

// Design review pages. Never registered in production.
if (app()->environment('local', 'testing')) {
    Route::get('/dev/design-system', ShowcaseController::class)
        ->middleware(LocalOnly::class)
        ->name('dev.design-system');

    Route::get('/dev/design-system/compare', CompareController::class)
        ->middleware(LocalOnly::class)
        ->name('dev.compare');

    Route::get('/dev/design-system/preview/{concept}', PreviewController::class)
        ->whereIn('concept', array_column(Concept::cases(), 'value'))
        ->middleware(LocalOnly::class)
        ->name('dev.preview');

    Route::get('/dev/m004-2', M0042CompareController::class)
        ->middleware(LocalOnly::class)
        ->name('dev.m004-2');

    Route::get('/dev/m004-2/login/{design}', M0042LoginPreviewController::class)
        ->whereIn('design', array_map(fn (M0042Design $design): string => $design->value, M0042Design::logins()))
        ->middleware(LocalOnly::class)
        ->name('dev.m004-2.login');

    Route::get('/dev/m004-2/dashboard/{design}', M0042DashboardPreviewController::class)
        ->whereIn('design', array_map(fn (M0042Design $design): string => $design->value, M0042Design::dashboards()))
        ->middleware(LocalAdminPreview::class)
        ->name('dev.m004-2.dashboard');
}
