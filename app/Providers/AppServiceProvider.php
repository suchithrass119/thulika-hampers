<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Surface N+1 queries and mistyped attributes while developing.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Block migrate:fresh, db:wipe and similar commands on live data.
        DB::prohibitDestructiveCommands($this->app->isProduction());
    }
}
