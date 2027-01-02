<?php

namespace App\Providers;

use App\Modules\Content\Homepage\HomepageSource;
use App\Modules\Content\Homepage\Mock\HomepageSource as MockHomepageSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomepageSource::class, MockHomepageSource::class);
    }

    public function boot(): void
    {
        // Surface N+1 queries and mistyped attributes while developing.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Block migrate:fresh, db:wipe and similar commands on live data.
        DB::prohibitDestructiveCommands($this->app->isProduction());

        URL::forceHttps($this->app->isProduction());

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
