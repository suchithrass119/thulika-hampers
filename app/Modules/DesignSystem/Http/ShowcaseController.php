<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\DesignSystem\Concept;
use App\Modules\DesignSystem\ConceptCatalog;
use App\Modules\DesignSystem\DesignTokens;
use App\Modules\DesignSystem\Direction;
use App\Modules\DesignSystem\Logo;
use App\Modules\DesignSystem\SampleCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ShowcaseController
{
    public function __invoke(Request $request): View
    {
        // Only the listed values are accepted; anything else falls back to the default.
        $concept = Concept::tryFrom($this->text($request, 'direction'));

        // D, E and F have their own pages; A, B and C keep the original showcase.
        if ($concept !== null && $concept->direction() === null) {
            return view($concept->view(), [
                'concept' => $concept,
                'content' => ConceptCatalog::for($concept),
                'clean' => $request->query('view') === 'clean',
            ]);
        }

        $direction = Direction::tryFrom($this->text($request, 'direction')) ?? Direction::Timeless;
        $logo = Logo::tryFrom($this->text($request, 'logo')) ?? $direction->suggestedLogo();

        return view('dev.design-system', [
            'direction' => $direction,
            'logo' => $logo,
            'colours' => DesignTokens::colours($direction),
            'products' => SampleCatalog::products(),
            'occasions' => SampleCatalog::occasions(),
        ]);
    }

    /** A list such as ?direction[]=x counts as empty instead of causing an error. */
    private function text(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? $value : '';
    }
}
