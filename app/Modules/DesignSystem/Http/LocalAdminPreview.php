<?php

namespace App\Modules\DesignSystem\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dashboard previews stay local, signed-in, and behind two-factor authentication.
 * The environment check runs here so production never redirects guests to login
 * and thereby confirm that a preview route exists.
 */
final class LocalAdminPreview
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(app()->environment('local', 'testing'), 404);

        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->is_active && $user->isAdministrator(), 403);

        if (! $user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('admin.two-factor');
        }

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
