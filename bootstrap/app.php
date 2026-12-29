<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Logs and cache files stay writable by both the developer and the web server group.
umask(0002);

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Every module may provide a routes.php file; it is picked up here.
        web: glob(__DIR__.'/../app/Modules/*/routes.php') ?: [],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(SecurityHeaders::class);

        // Only the host in APP_URL is accepted. Laravel skips this check when APP_ENV=local.
        $middleware->trustHosts(
            at: fn (): array => ['^'.preg_quote((string) parse_url((string) config('app.url'), PHP_URL_HOST)).'$'],
            subdomains: false,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
