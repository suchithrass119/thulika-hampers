<?php

use App\Modules\Catalog\Http\Controllers\Admin\AccountController;
use App\Modules\Catalog\Http\Controllers\Admin\CategoryController;
use App\Modules\Catalog\Http\Controllers\Admin\CollectionController;
use App\Modules\Catalog\Http\Controllers\Admin\DashboardController;
use App\Modules\Catalog\Http\Controllers\Admin\OccasionController;
use App\Modules\Catalog\Http\Controllers\Admin\ProductController;
use App\Modules\Catalog\Http\Controllers\Admin\SearchController;
use App\Modules\Catalog\Http\Controllers\MediaController;
use App\Modules\Catalog\Http\Controllers\ShopController;
use App\Modules\Customers\Http\AdminTwoFactorController;
use App\Modules\Inventory\Http\Controllers\InventoryController;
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
        Route::get('/admin/search', SearchController::class)
            ->middleware('throttle:30,1')
            ->name('admin.search');
        Route::get('/admin/account/settings', [AccountController::class, 'settings'])->name('admin.account.settings');
        Route::get('/admin/account/security', [AccountController::class, 'security'])->name('admin.account.security');

        Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/admin/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');
        Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::post('/admin/products/{product}/archive', [ProductController::class, 'archive'])->name('admin.products.archive');
        Route::post('/admin/products/{product}/restore', [ProductController::class, 'restore'])->name('admin.products.restore');
        Route::post('/admin/products/{product}/images', [ProductController::class, 'storeImage'])->name('admin.products.images.store');
        Route::post('/admin/products/{product}/images/order', [ProductController::class, 'reorderImages'])->name('admin.products.images.order');
        Route::delete('/admin/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('admin.products.images.destroy');

        Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/admin/categories/{category}', [CategoryController::class, 'show'])->name('admin.categories.show');
        Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::post('/admin/categories/{category}/archive', [CategoryController::class, 'archive'])->name('admin.categories.archive');
        Route::post('/admin/categories/{category}/restore', [CategoryController::class, 'restore'])->name('admin.categories.restore');

        Route::get('/admin/occasions', [OccasionController::class, 'index'])->name('admin.occasions.index');
        Route::get('/admin/occasions/create', [OccasionController::class, 'create'])->name('admin.occasions.create');
        Route::post('/admin/occasions', [OccasionController::class, 'store'])->name('admin.occasions.store');
        Route::get('/admin/occasions/{occasion}', [OccasionController::class, 'show'])->name('admin.occasions.show');
        Route::get('/admin/occasions/{occasion}/edit', [OccasionController::class, 'edit'])->name('admin.occasions.edit');
        Route::put('/admin/occasions/{occasion}', [OccasionController::class, 'update'])->name('admin.occasions.update');
        Route::post('/admin/occasions/{occasion}/archive', [OccasionController::class, 'archive'])->name('admin.occasions.archive');
        Route::post('/admin/occasions/{occasion}/restore', [OccasionController::class, 'restore'])->name('admin.occasions.restore');

        Route::get('/admin/collections', [CollectionController::class, 'index'])->name('admin.collections.index');
        Route::get('/admin/collections/create', [CollectionController::class, 'create'])->name('admin.collections.create');
        Route::post('/admin/collections', [CollectionController::class, 'store'])->name('admin.collections.store');
        Route::get('/admin/collections/{collection}', [CollectionController::class, 'show'])->name('admin.collections.show');
        Route::get('/admin/collections/{collection}/edit', [CollectionController::class, 'edit'])->name('admin.collections.edit');
        Route::put('/admin/collections/{collection}', [CollectionController::class, 'update'])->name('admin.collections.update');
        Route::post('/admin/collections/{collection}/archive', [CollectionController::class, 'archive'])->name('admin.collections.archive');
        Route::post('/admin/collections/{collection}/restore', [CollectionController::class, 'restore'])->name('admin.collections.restore');

        Route::get('/admin/inventory', [InventoryController::class, 'index'])->name('admin.inventory.index');
        Route::get('/admin/inventory/{variant}', [InventoryController::class, 'show'])->name('admin.inventory.show');
        Route::post('/admin/inventory/{variant}', [InventoryController::class, 'adjust'])->name('admin.inventory.adjust');
    });
});
