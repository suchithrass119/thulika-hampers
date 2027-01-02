<?php

namespace App\Modules\Content\Http;

use App\Modules\Content\Homepage\HomepageSource;
use App\Modules\DesignSystem\Direction;
use App\Modules\DesignSystem\Logo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

final class HomepageController
{
    public function __invoke(HomepageSource $source): View|Response
    {
        if (app()->isProduction()) {
            return response()
                ->view('storefront.closed')
                ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return response()
            ->view('storefront.home', [
                'content' => $source->content(),
                'logo' => Logo::Brush,
                'direction' => Direction::Timeless,
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
