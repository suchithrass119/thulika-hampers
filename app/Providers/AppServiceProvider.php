<?php

namespace App\Providers;

use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Catalog\Policies\CategoryPolicy;
use App\Modules\Catalog\Policies\CollectionPolicy;
use App\Modules\Catalog\Policies\OccasionPolicy;
use App\Modules\Catalog\Policies\ProductPolicy;
use App\Modules\Catalog\Support\AdminNavigation;
use App\Modules\Catalog\Support\DashboardData;
use App\Modules\Content\Homepage\DatabaseHomepageSource;
use App\Modules\Content\Homepage\HomepageSource;
use App\Modules\Customers\Console\CreateAdministratorCommand;
use App\Modules\Inventory\Policies\InventoryPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomepageSource::class, DatabaseHomepageSource::class);
        $this->app->singleton(DashboardData::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        DB::prohibitDestructiveCommands($this->app->isProduction());

        URL::forceHttps($this->app->isProduction());

        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Occasion::class, OccasionPolicy::class);
        Gate::policy(Collection::class, CollectionPolicy::class);
        Gate::policy(ProductVariant::class, InventoryPolicy::class);

        View::composer(['admin.layout', 'admin.partials.sidebar', 'components.admin.sidebar'], function ($view): void {
            $view->with('adminNav', app(AdminNavigation::class)->groups(auth()->user()));
        });

        View::composer(['admin.partials.topbar'], function ($view): void {
            $alerts = ['count' => 0, 'items' => collect()];

            if (auth()->user()?->can('viewAny', Product::class) === true) {
                $alerts = app(DashboardData::class)->alerts();
            }

            $view->with('adminAlerts', $alerts['items']);
            $view->with('adminAlertCount', $alerts['count']);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([CreateAdministratorCommand::class]);
        }

        if (config('database.connections.mysql.username') === 'root') {
            throw new RuntimeException('The application must not connect to MySQL as root. Set DB_USERNAME to a restricted user.');
        }

        if ($this->app->environment('testing')) {
            if (config('database.connections.mysql.database') !== 'thulika_test') {
                throw new RuntimeException('Tests must use the thulika_test database.');
            }

            if (config('database.connections.mysql.username') !== 'thulika_test') {
                throw new RuntimeException('Tests must use the thulika_test database user.');
            }
        }
    }
}
