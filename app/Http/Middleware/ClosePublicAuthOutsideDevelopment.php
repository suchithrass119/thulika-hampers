<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ClosePublicAuthOutsideDevelopment
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isProduction() && $request->is(
            'login',
            'logout',
            'admin',
            'admin/*',
            'shop',
            'shop/*',
            'media/*',
            'forgot-password',
            'reset-password',
            'reset-password/*',
            'two-factor-challenge',
            'user/*',
        )) {
            abort(404);
        }

        return $next($request);
    }
}
