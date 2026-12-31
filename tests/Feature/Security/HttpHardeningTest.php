<?php

namespace Tests\Feature\Security;

use App\Providers\AppServiceProvider;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as Router;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class HttpHardeningTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    #[DataProvider('pages')]
    public function test_every_response_carries_security_headers(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');

        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString("frame-ancestors 'none'", $policy);
        $this->assertStringNotContainsString('unsafe-inline', $policy);
        $this->assertStringNotContainsString('unsafe-eval', $policy);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function pages(): array
    {
        return ['page' => ['/'], 'error page' => ['/no-such-page']];
    }

    public function test_hsts_is_sent_only_when_enabled_and_over_https(): void
    {
        $this->get('https://localhost/')->assertHeaderMissing('Strict-Transport-Security');

        config(['security.hsts_max_age' => 300]);

        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=300');
    }

    public function test_only_the_configured_host_is_trusted(): void
    {
        config(['app.url' => 'https://shop.example']);

        $patterns = app(TrustHosts::class)->hosts();

        $this->assertCount(1, $patterns);
        $this->assertMatchesRegularExpression('{'.$patterns[0].'}i', 'shop.example');
        $this->assertDoesNotMatchRegularExpression('{'.$patterns[0].'}i', 'evil.example');
        $this->assertDoesNotMatchRegularExpression('{'.$patterns[0].'}i', 'shop.example.evil.example');
        $this->assertDoesNotMatchRegularExpression('{'.$patterns[0].'}i', 'shopxexample');
    }

    public function test_other_origins_get_no_cors_access(): void
    {
        $this->get('/', ['Origin' => 'https://evil.example'])
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_session_cookie_is_protected(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
        $this->assertSame('json', config('session.serialization'));
    }

    public function test_every_state_changing_route_is_csrf_protected(): void
    {
        $unprotected = collect(Router::getRoutes()->getRoutes())
            ->filter(fn (Route $route): bool => array_diff($route->methods(), ['GET', 'HEAD', 'OPTIONS']) !== [])
            ->reject(fn (Route $route): bool => in_array('web', $route->gatherMiddleware(), true))
            ->map(fn (Route $route): string => $route->uri())
            ->values()
            ->all();

        $this->assertSame([], $unprotected);
    }

    public function test_the_application_refuses_the_mysql_root_account(): void
    {
        config(['database.connections.mysql.username' => 'root']);

        $this->expectException(RuntimeException::class);

        (new AppServiceProvider($this->app))->boot();
    }

    public function test_tests_refuse_the_development_database(): void
    {
        config(['database.connections.mysql.database' => 'thulika']);

        $this->expectException(RuntimeException::class);

        (new AppServiceProvider($this->app))->boot();
    }

    public function test_tests_refuse_the_development_database_user(): void
    {
        config(['database.connections.mysql.username' => 'thulika']);

        $this->expectException(RuntimeException::class);

        (new AppServiceProvider($this->app))->boot();
    }
}
