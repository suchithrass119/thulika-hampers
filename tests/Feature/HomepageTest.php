<?php

namespace Tests\Feature;

use App\Modules\Content\Homepage\Mock\HomepageSource;
use Database\Seeders\CatalogueDemoSeeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(CatalogueDemoSeeder::class);
    }

    public function test_homepage_shows_design_a_with_sample_data(): void
    {
        $html = (string) $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('data-direction="timeless"', false)
            ->assertSee('Thoughtful Gifts')
            ->assertSee('Shop by occasion')
            ->assertSee('Featured hampers')
            ->assertSee('Bestsellers')
            ->assertSee('Personalised gifts')
            ->assertSee('Birthday hampers')
            ->assertSee('Anniversary hampers')
            ->assertSee('Wedding hampers')
            ->assertSee('Baby hampers')
            ->assertSee('Festive collections')
            ->assertSee('Corporate gifting')
            ->assertSee('Custom hamper enquiry')
            ->assertSee('Our story')
            ->assertSee('Why choose Thulika Hampers')
            ->assertSee('Sample data')
            ->assertSee('The Midnight Keepsake')
            ->assertSee('Contact details will be published before orders open.')
            ->assertDontSee('Kind words')
            ->assertDontSee('delivered on the day you choose')
            ->getContent();

        $this->assertStringContainsString('id="midnight-keepsake"', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('noindex, nofollow', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('name="description"', $html);
    }

    public function test_homepage_markup_has_no_inline_code_or_unsafe_links(): void
    {
        $html = (string) $this->get(route('home'))->getContent();

        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);
        $this->assertDoesNotMatchRegularExpression('/javascript:/i', $html);

        preg_match_all('/(?:src|srcset|action|href)="(https?:\/\/[^"]+)"/i', $html, $matches);

        foreach ($matches[1] as $url) {
            $this->assertContains(parse_url($url, PHP_URL_HOST), ['localhost', parse_url((string) config('app.url'), PHP_URL_HOST)], $url);
        }
    }

    public function test_homepage_ignores_hostile_query_input(): void
    {
        $this->get('/?q='.rawurlencode('<script>alert(1)</script>').'&note='.rawurlencode("' OR 1=1 --"))
            ->assertOk()
            ->assertDontSee('alert(1)', false)
            ->assertDontSee("' OR 1=1 --", false);

        $this->get('/?q[]=gifts')->assertOk();
        $this->assertTrue(DB::table('products')->where('slug', 'midnight-keepsake')->exists());
    }

    public function test_homepage_accepts_only_reading(): void
    {
        $this->post(route('home'))->assertStatus(405);
    }

    public function test_production_closes_the_storefront_and_refuses_sample_data(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('The storefront is not open.')
            ->assertDontSee('The Midnight Keepsake')
            ->assertDontSee('Sample data');

        $this->expectException(RuntimeException::class);
        (new HomepageSource)->content();
    }

    public function test_design_previews_remain_available_locally(): void
    {
        $this->get('/dev/design-system/preview/romantic')->assertOk()->assertSee('Romantic Boutique');
        $this->get('/dev/design-system/preview/minimal')->assertOk();
        $this->get('/dev/design-system/compare')->assertOk();
    }
}
