<?php

use App\Modules\Catalog\Http\Controllers\Admin\CategoryController;
use App\Modules\Catalog\Http\Controllers\Admin\DashboardController;
use App\Modules\Catalog\Http\Controllers\Admin\ProductController;
use App\Modules\Catalog\Http\Controllers\MediaController;
use App\Modules\Catalog\Http\Controllers\ShopController;
use App\Modules\Customers\Http\AdminTwoFactorController;
use Illuminate\Support\Facades\Route;

Route::middleware('shop.local')->group(function (): void {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/shop/{slug}', [ShopController::class, 'show'])
        ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
        ->name('shop.show');
    Route::get('/media/{image}/{size}', [MediaController::class, 'show'])
        ->where('size', 'thumb|card|full')
        ->name('media.show');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/admin/two-factor', AdminTwoFactorController::class)->name('admin.two-factor');

    Route::middleware('admin.2fa')->group(function (): void {
        Route::get('/admin', DashboardController::class)->name('admin.dashboard');

        Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/admin/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');
        Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::post('/admin/products/{product}/archive', [ProductController::class, 'archive'])->name('admin.products.archive');
        Route::post('/admin/products/{product}/images', [ProductController::class, 'storeImage'])->name('admin.products.images.store');
        Route::delete('/admin/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('admin.products.images.destroy');

        Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::post('/admin/categories/{category}/archive', [CategoryController::class, 'archive'])->name('admin.categories.archive');
    });
});
