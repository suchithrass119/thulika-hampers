<?php

namespace Tests\Feature\DesignSystem;

use App\Modules\DesignSystem\DesignTokens;
use App\Modules\DesignSystem\Direction;
use App\Modules\DesignSystem\Logo;
use Illuminate\Support\Facades\Process;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ShowcaseTest extends TestCase
{
    private const URL = '/dev/design-system';

    /** @return iterable<string, array{Direction}> */
    public static function directions(): iterable
    {
        foreach (Direction::cases() as $direction) {
            yield $direction->value => [$direction];
        }
    }

    #[DataProvider('directions')]
    public function test_each_direction_renders_with_its_theme(Direction $direction): void
    {
        $this->get(self::URL.'?direction='.$direction->value)
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<div class="stage" data-direction="'.$direction->value.'">', false)
            ->assertSee('All products and prices are samples.')
            ->assertDontSee('Design review.');
    }

    public function test_unknown_or_hostile_options_fall_back_to_the_default(): void
    {
        foreach (['direction=../../.env', 'direction="><script>alert(1)</script>', 'direction[]=romantic', 'logo=<svg onload=alert(1)>'] as $query) {
            $this->get(self::URL.'?'.$query)
                ->assertOk()
                ->assertSee('<div class="stage" data-direction="timeless">', false)
                ->assertDontSee('alert(1)', false);
        }
    }

    public function test_the_page_has_no_inline_code_or_external_files(): void
    {
        foreach (Direction::cases() as $direction) {
            $html = (string) $this->get(self::URL.'?direction='.$direction->value)->getContent();

            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
            $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);

            preg_match_all('/(?:src|srcset|action)="(https?:\/\/[^"]+)"|<link[^>]+href="(https?:\/\/[^"]+)"/i', $html, $matches);

            foreach (array_filter([...$matches[1], ...$matches[2]]) as $url) {
                $this->assertContains(parse_url($url, PHP_URL_HOST), ['localhost', parse_url((string) config('app.url'), PHP_URL_HOST)], $url);
            }
        }
    }

    public function test_production_refuses_the_page_even_with_a_cached_route(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(self::URL)->assertNotFound();
    }

    public function test_production_never_registers_the_route(): void
    {
        $result = Process::path(base_path())
            ->env(['APP_ENV' => 'production', 'APP_ROUTES_CACHE' => storage_path('framework/testing/no-route-cache.php')])
            ->run([PHP_BINARY, 'artisan', 'route:list', '--json']);

        $this->assertTrue($result->successful(), $result->errorOutput());
        $this->assertStringNotContainsString('design-system', $result->output());
        $this->assertStringContainsString('home', $result->output());
    }

    #[DataProvider('directions')]
    public function test_text_colours_meet_wcag_aa(Direction $direction): void
    {
        $c = DesignTokens::colours($direction);

        $pairs = [
            ['ink', 'page'], ['ink', 'surface'], ['ink', 'tint'], ['ink', 'accent'],
            ['muted', 'page'], ['muted', 'surface'], ['muted', 'tint'],
            ['action', 'page'], ['action', 'surface'], ['on-action', 'action'], ['on-action', 'action-hover'], ['on-deep', 'deep'],
        ];

        foreach ($pairs as [$text, $background]) {
            $this->assertGreaterThanOrEqual(4.5, DesignTokens::contrast($c[$text], $c[$background]), "{$text} on {$background}");
        }

        // Field borders are not text, but must still be visible.
        $this->assertGreaterThanOrEqual(3, DesignTokens::contrast($c['control'], $c['surface']));
    }

    public function test_every_logo_file_exists(): void
    {
        foreach (Logo::cases() as $logo) {
            $this->assertFileExists(public_path("brand/{$logo->value}-favicon.svg"));

            foreach (['wordmark', 'monogram', 'icon'] as $part) {
                foreach (['light', 'dark'] as $tone) {
                    $this->assertFileExists(public_path("brand/{$logo->value}-{$part}-{$tone}.svg"));
                }
            }
        }
    }
}
