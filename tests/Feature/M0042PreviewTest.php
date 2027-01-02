<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\DesignSystem\DesignTokens;
use App\Modules\DesignSystem\M0042Design;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Support\Facades\Process;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class M0042PreviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_comparison_page_lists_all_six_previews(): void
    {
        $page = $this->get('/dev/m004-2')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Login and dashboard alternatives')
            ->assertSee('The official sign-in page and dashboard remain unchanged');

        foreach (M0042Design::cases() as $design) {
            $page->assertSee($design->label());
        }
    }

    #[DataProvider('logins')]
    public function test_login_previews_keep_the_existing_sign_in_form(M0042Design $design): void
    {
        $html = (string) $this->get('/dev/m004-2/login/'.$design->value)
            ->assertOk()
            ->assertSee('Preview only')
            ->assertSee(route('login'), false)
            ->assertSee('name="remember"', false)
            ->assertSee('data-password-toggle', false)
            ->assertDontSee('Revenue')
            ->getContent();

        $this->assertCleanMarkup($html);
        $this->get('/login')->assertOk()->assertSee('Administrator sign in')->assertDontSee('Preview only');
    }

    #[DataProvider('dashboards')]
    public function test_dashboard_previews_require_administrator_two_factor_and_show_catalogue_figures(M0042Design $design): void
    {
        $this->get('/dev/m004-2/dashboard/'.$design->value)->assertRedirect('/login');

        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/dev/m004-2/dashboard/'.$design->value)->assertForbidden();

        $pending = User::factory()->administrator()->create();
        $pending->two_factor_secret = null;
        $pending->two_factor_confirmed_at = null;
        $pending->save();
        $this->actingAs($pending)->get('/dev/m004-2/dashboard/'.$design->value)->assertRedirect(route('admin.two-factor'));

        $admin = User::factory()->administrator()->create();
        $html = (string) $this->actingAs($admin)->get('/dev/m004-2/dashboard/'.$design->value)
            ->assertOk()
            ->assertSee('The official dashboard is unchanged')
            ->assertSee('demonstration products')
            ->assertDontSee('Revenue')
            ->assertDontSee('Orders')
            ->getContent();

        $this->assertCleanMarkup($html);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total products')
            ->assertDontSee('Dashboard '.$design->letter().' preview');
    }

    public function test_hostile_preview_names_are_rejected(): void
    {
        foreach (["' OR 1=1 --", '<script>alert(1)</script>', 'login-d', 'dashboard-z'] as $value) {
            $this->get('/dev/m004-2/login/'.rawurlencode($value))->assertNotFound();
            $this->get('/dev/m004-2/dashboard/'.rawurlencode($value))->assertNotFound();
        }

        $this->get('/dev/m004-2/login/login-a?device='.rawurlencode('<script>alert(1)</script>'))
            ->assertOk()
            ->assertDontSee('alert(1)', false)
            ->assertDontSee('m42-force-', false);
    }

    public function test_previews_accept_only_reading(): void
    {
        $this->post('/dev/m004-2')->assertStatus(405);
        $this->post('/dev/m004-2/login/login-a')->assertStatus(405);
        $this->post('/dev/m004-2/dashboard/dashboard-a')->assertStatus(405);
    }

    public function test_production_refuses_m004_2_previews(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('/dev/m004-2')->assertNotFound();
        $this->get('/dev/m004-2/login/login-a')->assertNotFound();
        $this->get('/dev/m004-2/dashboard/dashboard-a')->assertNotFound();
    }

    public function test_production_never_registers_m004_2_routes(): void
    {
        $result = Process::path(base_path())
            ->env(['APP_ENV' => 'production', 'APP_ROUTES_CACHE' => storage_path('framework/testing/no-route-cache.php')])
            ->run([PHP_BINARY, 'artisan', 'route:list', '--json']);

        $this->assertTrue($result->successful(), $result->errorOutput());
        $this->assertStringNotContainsString('m004-2', $result->output());
    }

    public function test_preview_colour_pairs_meet_wcag_aa(): void
    {
        foreach ([
            ['#2b2422', '#f6efe6'],
            ['#2b2422', '#fffdf9'],
            ['#6a5b56', '#fffdf9'],
            ['#6a5b56', '#f6efe6'],
            ['#3f1c27', '#fffdf9'],
            ['#ffffff', '#632d3c'],
            ['#faf3e8', '#3f1c27'],
            ['#c6a46c', '#3f1c27'],
            ['#8a5a12', '#fffdf9'],
            ['#8a5a12', '#f6efe6'],
            ['#8a5a12', '#f8efd8'],
            ['#9b2323', '#f8e4e4'],
            ['#3f4d73', '#e7eaf3'],
        ] as [$text, $background]) {
            $this->assertGreaterThanOrEqual(4.5, DesignTokens::contrast($text, $background), "{$text} on {$background}");
        }
    }

    /** @return iterable<string, array{M0042Design}> */
    public static function logins(): iterable
    {
        foreach (M0042Design::logins() as $design) {
            yield $design->value => [$design];
        }
    }

    /** @return iterable<string, array{M0042Design}> */
    public static function dashboards(): iterable
    {
        foreach (M0042Design::dashboards() as $design) {
            yield $design->value => [$design];
        }
    }

    private function assertCleanMarkup(string $html): void
    {
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);
    }
}
