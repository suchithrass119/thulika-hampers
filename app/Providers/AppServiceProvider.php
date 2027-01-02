<?php

namespace App\Providers;

use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Policies\CategoryPolicy;
use App\Modules\Catalog\Policies\ProductPolicy;
use App\Modules\Content\Homepage\DatabaseHomepageSource;
use App\Modules\Content\Homepage\HomepageSource;
use App\Modules\Customers\Console\CreateAdministratorCommand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomepageSource::class, DatabaseHomepageSource::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        DB::prohibitDestructiveCommands($this->app->isProduction());

        URL::forceHttps($this->app->isProduction());

        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);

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
