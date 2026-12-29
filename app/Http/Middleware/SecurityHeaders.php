<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        $response->headers->add([
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), geolocation=(), microphone=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ]);

        // Laravel's debug screen needs inline code. It never appears in production.
        $isDebugScreen = $response->isServerError() && config('app.debug') && ! app()->isProduction();

        if (! $isDebugScreen) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }

        $hstsMaxAge = (int) config('security.hsts_max_age');

        if ($hstsMaxAge > 0 && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', "max-age={$hstsMaxAge}");
        }

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        $policy = [
            'default-src' => "'self'",
            'script-src' => "'self'",
            'style-src' => "'self'",
            'img-src' => "'self' data:",
            'font-src' => "'self'",
            'connect-src' => "'self'",
            'media-src' => "'self'",
            'object-src' => "'none'",
            'base-uri' => "'none'",
            'form-action' => "'self'",
            'frame-ancestors' => "'none'",
        ];

        // "npm run dev" serves assets from its own port and injects style tags.
        if (! app()->isProduction() && Vite::isRunningHot()) {
            $server = trim((string) file_get_contents(Vite::hotFile()));
            $socket = preg_replace('/^http/', 'ws', $server);

            $policy['script-src'] .= " {$server}";
            $policy['style-src'] .= " {$server} 'unsafe-inline'";
            $policy['img-src'] .= " {$server}";
            $policy['font-src'] .= " {$server}";
            $policy['connect-src'] .= " {$server} {$socket}";
        }

        return collect($policy)
            ->map(fn (string $sources, string $directive): string => "{$directive} {$sources}")
            ->implode('; ');
    }
}
