<?php

namespace Tests\Feature\DesignSystem;

use App\Modules\DesignSystem\Concept;
use App\Modules\DesignSystem\ConceptCatalog;
use App\Modules\DesignSystem\DesignTokens;
use App\Modules\DesignSystem\Direction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ConceptPreviewTest extends TestCase
{
    private const BASE = '/dev/design-system';

    /** @return iterable<string, array{Concept}> */
    public static function concepts(): iterable
    {
        foreach (Concept::cases() as $concept) {
            yield $concept->value => [$concept];
        }
    }

    public function test_all_six_concepts_are_available(): void
    {
        $this->assertSame(['A', 'B', 'C', 'D', 'E', 'F'], array_map(fn (Concept $c): string => $c->letter(), Concept::cases()));
        $this->assertCount(3, Direction::cases());

        $page = $this->get(self::BASE.'/compare')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        foreach (Concept::cases() as $concept) {
            $page->assertSee($concept->label())->assertSee(route('dev.preview', $concept->value), false);

            foreach (['hero', 'card', 'mobile'] as $kind) {
                $this->assertFileExists(public_path("images/compare/{$concept->value}-{$kind}.jpg"));
            }
        }
    }

    #[DataProvider('concepts')]
    public function test_each_concept_has_a_complete_preview(Concept $concept): void
    {
        $html = (string) $this->get(self::BASE."/preview/{$concept->value}")
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('data-direction="'.$concept->value.'"', false)
            ->assertSee('Design switcher')
            ->assertSee($concept->next()->label())
            ->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        // Nine content sections, plus announcement, header and footer.
        $this->assertGreaterThanOrEqual(9, substr_count($html, '<section'));
        $this->assertStringContainsString('<header', $html);
        $this->assertStringContainsString('<footer', $html);
        $this->assertMatchesRegularExpression('/sample/i', $html);
        $this->assertCount(4, ConceptCatalog::for($concept)['products']);

        $this->get(self::BASE."/preview/{$concept->value}?view=clean")->assertOk()->assertDontSee('Design switcher');
    }

    #[DataProvider('concepts')]
    public function test_previews_have_no_inline_code_or_external_files(Concept $concept): void
    {
        $this->assertCleanMarkup((string) $this->get(self::BASE."/preview/{$concept->value}")->getContent());
        $this->assertCleanMarkup((string) $this->get(self::BASE.'/compare')->getContent());
    }

    public function test_the_original_address_also_opens_new_concepts(): void
    {
        $this->get(self::BASE.'?direction=royal')->assertOk()->assertSee('Gifts worthy');
        $this->get(self::BASE.'?direction=timeless')->assertOk()->assertSee('Three directions')->assertSee(route('dev.compare'), false);
    }

    public function test_hostile_input_is_refused_or_ignored_without_touching_the_database(): void
    {
        DB::enableQueryLog();

        foreach (["' OR 1=1 --", '<script>alert(1)</script>', '..%2F..%2F.env', 'ROYAL'] as $value) {
            $this->get(self::BASE.'/preview/'.rawurlencode($value))->assertNotFound();
            $this->get(self::BASE.'?direction='.rawurlencode($value))->assertOk()->assertDontSee('alert(1)', false);
            $this->get(self::BASE.'/preview/royal?view='.rawurlencode($value))->assertOk()->assertSee('Design switcher')->assertDontSee('alert(1)', false);
        }

        $this->get(self::BASE.'/preview/royal?view[]=clean')->assertOk()->assertSee('Design switcher');
        $this->assertSame([], DB::getQueryLog());
    }

    public function test_previews_accept_only_reading(): void
    {
        $this->post(self::BASE.'/preview/royal')->assertStatus(405);
        $this->post(self::BASE.'/compare')->assertStatus(405);
    }

    public function test_production_refuses_previews_even_with_cached_routes(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(self::BASE.'/compare')->assertNotFound();
        $this->get(self::BASE.'/preview/royal')->assertNotFound();
    }

    public function test_production_never_registers_preview_routes(): void
    {
        $result = Process::path(base_path())
            ->env(['APP_ENV' => 'production', 'APP_ROUTES_CACHE' => storage_path('framework/testing/no-route-cache.php')])
            ->run([PHP_BINARY, 'artisan', 'route:list', '--json']);

        $this->assertTrue($result->successful(), $result->errorOutput());
        $this->assertStringNotContainsString('dev.', $result->output());
        $this->assertStringNotContainsString('design-system', $result->output());
    }

    public function test_new_concept_text_colours_meet_wcag_aa(): void
    {
        foreach (['royal', 'minimal', 'enchanted'] as $name) {
            preg_match_all('/--color-([a-z-]+):\s*(#[0-9a-f]{6});/i', (string) file_get_contents(resource_path("css/concepts/{$name}.css")), $m);
            $c = array_combine($m[1], $m[2]);

            foreach ([['ink', 'page'], ['ink', 'tint'], ['muted', 'page'], ['muted', 'surface'], ['muted', 'tint'], ['action', 'page'], ['on-action', 'action'], ['on-action', 'action-hover'], ['on-deep', 'deep']] as [$text, $background]) {
                $this->assertGreaterThanOrEqual(4.5, DesignTokens::contrast($c[$text], $c[$background]), "{$name}: {$text} on {$background}");
            }
        }

        // Pairings particular to one concept.
        foreach ([['#7a5f30', '#f8f3e9'], ['#7a5f30', '#efe8d9'], ['#d6bd8c', '#244d40'], ['#0e2a22', '#b89a65'], ['#c9cfc4', '#163d32'], ['#5a544d', '#e7ded2'], ['#c5ae87', '#252525'], ['#b5ada3', '#252525'], ['#8e4a66', '#fff9f2'], ['#8e4a66', '#eee7f3'], ['#5e4857', '#eee7f3']] as [$text, $background]) {
            $this->assertGreaterThanOrEqual(4.5, DesignTokens::contrast($text, $background), "{$text} on {$background}");
        }
    }

    public function test_artwork_holds_nothing_active_or_external(): void
    {
        $files = glob(resource_path('images/art/*.svg')) ?: [];
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $svg = (string) file_get_contents($file);
            $this->assertNotFalse(simplexml_load_string($svg, options: LIBXML_NONET), $file);
            $this->assertDoesNotMatchRegularExpression('/<(script|foreignObject|iframe|image|use|style|animate|set)\b|\son\w+\s*=|href\s*=|javascript:|<!(DOCTYPE|ENTITY)|url\(/i', $svg, $file);
        }
    }

    private function assertCleanMarkup(string $html): void
    {
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\ssrc=)/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<style|\sstyle=|\son[a-z]+="/i', $html);

        preg_match_all('/(?:src|srcset|action|href)="(https?:\/\/[^"]+)"/i', $html, $matches);

        foreach ($matches[1] as $url) {
            $this->assertContains(parse_url($url, PHP_URL_HOST), ['localhost', parse_url((string) config('app.url'), PHP_URL_HOST)], $url);
        }
    }
}
