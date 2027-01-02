<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Support\DashboardData;
use App\Modules\Content\Services\AuditLogger;
use App\Modules\DesignSystem\DesignTokens;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

class M0042PreviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_comparison_page_lists_the_official_login_and_dashboard(): void
    {
        $this->get('/dev/m004-2')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Login A+')
            ->assertSee('Dashboard K')
            ->assertSee('Royal Luxury Business Suite')
            ->assertSee('Dashboard Designs A to J were rejected')
            ->assertDontSee('Modern E-commerce Pro')
            ->assertDontSee('Premium SaaS Analytics')
            ->assertDontSee('Luxury Business Intelligence')
            ->assertDontSee('Premium Business Command Centre')
            ->assertDontSee('Luxury Editorial Dashboard');
    }

    public function test_rejected_dashboard_previews_are_not_available(): void
    {
        foreach (['dashboard-a', 'dashboard-d', 'dashboard-g', 'dashboard-h', 'dashboard-i', 'dashboard-j'] as $design) {
            $this->get('/dev/m004-2/dashboard/'.$design)->assertNotFound();
        }
    }

    public function test_official_dashboard_requires_administrator_two_factor_and_shows_catalogue_figures(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect('/login');

        $customer = User::factory()->create();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();

        $pending = User::factory()->administrator()->create();
        $pending->two_factor_secret = null;
        $pending->two_factor_confirmed_at = null;
        $pending->save();
        $this->actingAs($pending)->get(route('admin.dashboard'))->assertRedirect(route('admin.two-factor'));

        $admin = User::factory()->administrator()->create(['name' => 'Asha Menon']);
        $html = (string) $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Asha')
            ->assertSee('Thulika Hampers today')
            ->assertSee('demonstration products')
            ->assertSee('Featured hampers')
            ->assertSee('Low-stock alerts')
            ->assertSee('Recent activity')
            ->assertSee('The Midnight Keepsake')
            ->assertDontSee('product.created')
            ->assertDontSee('Revenue')
            ->assertDontSee('Best-selling')
            ->getContent();

        $this->assertCleanMarkup($html);
    }

    public function test_recent_activity_shows_catalogue_names_without_raw_audit_keys(): void
    {
        $admin = User::factory()->administrator()->create();
        $collection = Collection::query()->firstOrFail();
        app(AuditLogger::class)->record($admin, 'collection.updated', $collection, [
            'name' => $collection->name,
            'slug' => $collection->slug,
        ]);
        app(AuditLogger::class)->record($admin, 'collection.archived', null, [
            'slug' => 'valentine-collection',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Collection updated: '.$collection->name)
            ->assertSee('Collection archived: Valentine Collection')
            ->assertDontSee('collection.updated')
            ->assertDontSee('collection.archived');
    }

    public function test_dashboard_data_uses_a_bounded_query_count(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $data = app(DashboardData::class)->gather();

        $this->assertLessThanOrEqual(16, count(DB::getQueryLog()));
        $this->assertNotEmpty($data['featuredProducts']);
        $this->assertArrayHasKey('image', $data['featuredProducts'][0]);
        $this->assertTrue($data['statusChart']['total'] >= 1);
    }

    public function test_admin_search_is_authorized_validated_and_escaped(): void
    {
        $this->get('/admin/search?q=rose')->assertRedirect('/login');

        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin/search?q=rose')->assertForbidden();

        $admin = User::factory()->administrator()->create();
        $this->actingAs($admin)->get('/admin/search?q='.rawurlencode('<script>alert(1)</script>'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Results for');

        $this->from('/admin')->actingAs($admin)->get('/admin/search?q='.str_repeat('a', 81))->assertSessionHasErrors('q');
        $this->actingAs($admin)->get('/admin/search?q=Rose')
            ->assertOk()
            ->assertSee('Rose Reverie');
    }

    public function test_hostile_preview_names_are_rejected(): void
    {
        foreach (["' OR 1=1 --", '<script>alert(1)</script>', 'login-a', 'dashboard-a', 'dashboard-d', 'dashboard-g', 'dashboard-z'] as $value) {
            $this->get('/dev/m004-2/login/'.rawurlencode($value))->assertNotFound();
            $this->get('/dev/m004-2/dashboard/'.rawurlencode($value))->assertNotFound();
        }
    }

    public function test_previews_accept_only_reading(): void
    {
        $this->post('/dev/m004-2')->assertStatus(405);
        $this->post('/admin/search')->assertStatus(405);
    }

    public function test_production_refuses_m004_2_previews(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('/dev/m004-2')->assertNotFound();
        $this->get('/dev/m004-2/dashboard/dashboard-h')->assertNotFound();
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
            ['#3b1a22', '#fbf7ef'],
            ['#3b1a22', '#fffdf9'],
            ['#6a4a52', '#fffdf9'],
            ['#6a4a52', '#fbf7ef'],
            ['#4b1524', '#fffdf9'],
            ['#fbf7ef', '#500a1b'],
            ['#fbf7ef', '#5c0c22'],
            ['#d5ae70', '#500a1b'],
            ['#4b1524', '#d5ae70'],
            ['#8a5a12', '#fffdf9'],
            ['#8a5a12', '#fbf7ef'],
            ['#8a5a12', '#f8efd8'],
            ['#9b2323', '#f8e4e4'],
            ['#2f6b45', '#e5f2ea'],
        ] as [$text, $background]) {
            $this->assertGreaterThanOrEqual(4.5, DesignTokens::contrast($text, $background), "{$text} on {$background}");
        }
    }

    private function assertCleanMarkup(string $html): void
    {
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);
    }
}
