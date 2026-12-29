<?php

namespace Tests\Feature\Security;

use Tests\TestCase;

/** An SVG opened on its own address is a document, so ours may hold drawings only. */
class SvgSafetyTest extends TestCase
{
    public function test_public_svg_files_hold_nothing_active_or_external(): void
    {
        $files = [...glob(public_path('brand/*.svg')) ?: [], ...glob(public_path('images/*.svg')) ?: []];

        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $svg = (string) file_get_contents($file);

            $this->assertNotFalse(simplexml_load_string($svg, options: LIBXML_NONET), $file);
            $this->assertDoesNotMatchRegularExpression('/<(script|foreignObject|iframe|image|use|style|animate|set)\b|\son\w+\s*=|(xlink:)?href\s*=|javascript:|<!(DOCTYPE|ENTITY)|url\(/i', $svg, $file);
        }
    }
}
