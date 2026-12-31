<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\DesignSystem\Concept;
use App\Modules\DesignSystem\ConceptCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PreviewController
{
    public function __invoke(Request $request, Concept $concept): View
    {
        return view($concept->view(), [
            'concept' => $concept,
            'content' => ConceptCatalog::for($concept),
            // ?view=clean leaves out the switcher, for an untouched view of the page.
            'clean' => $request->query('view') === 'clean',
        ]);
    }
}
