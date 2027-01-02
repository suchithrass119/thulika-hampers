<?php

namespace Tests\Feature;

use App\Modules\DesignSystem\DesignTokens;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminContrastTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function pairs(): array
    {
        return [
            'sidebar text' => ['#faf3e8', '#3f1c27'],
            'champagne on sidebar' => ['#c6a46c', '#3f1c27'],
            'role on sidebar' => ['#eadfd4', '#3f1c27'],
            'search text' => ['#faf3e8', '#5a2a38'],
            'search placeholder' => ['#e4cfd4', '#5a2a38'],
            'active navigation' => ['#ffffff', '#8a4a58'],
            'top bar and title bar' => ['#ffffff', '#632d3c'],
            'primary button' => ['#ffffff', '#632d3c'],
            'ghost button' => ['#632d3c', '#ffffff'],
            'body on page' => ['#2b2422', '#f6efe6'],
            'body on card' => ['#2b2422', '#fffdf9'],
            'muted on page' => ['#6a5b56', '#f6efe6'],
            'muted on card' => ['#6a5b56', '#fffdf9'],
            'muted on blush' => ['#6a5b56', '#f6e8e6'],
            'ink on card' => ['#3f1c27', '#fffdf9'],
            'table header' => ['#ffffff', '#632d3c'],
            'table link on white' => ['#632d3c', '#ffffff'],
            'table link on blush' => ['#632d3c', '#f6e8e6'],
            'success badge' => ['#2f6b45', '#e5f2ea'],
            'warning badge' => ['#8a5a12', '#f8efd8'],
            'danger badge' => ['#9b2323', '#f8e4e4'],
            'info badge' => ['#3f4d73', '#e7eaf3'],
            'avatar' => ['#3f1c27', '#d8a7a7'],
            'input text' => ['#2b2422', '#ffffff'],
        ];
    }

    #[DataProvider('pairs')]
    public function test_administration_text_pairs_meet_wcag_aa(string $foreground, string $background): void
    {
        $this->assertGreaterThanOrEqual(
            4.5,
            DesignTokens::contrast($foreground, $background),
            "{$foreground} on {$background}",
        );
    }
}
