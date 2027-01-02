<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Support\DashboardPreviewData;
use App\Modules\DesignSystem\M0042Design;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class M0042DashboardPreviewController
{
    public function __invoke(Request $request, string $design, DashboardPreviewData $data): View
    {
        Gate::authorize('viewAny', Product::class);

        $preview = M0042Design::tryFrom($design);
        abort_unless($preview instanceof M0042Design && ! $preview->isLogin(), 404);

        return view($preview->view(), [
            'design' => $preview,
            'device' => $this->device($request),
            ...$data->gather(),
        ]);
    }

    private function device(Request $request): ?string
    {
        $device = $request->query('device');

        return is_string($device) && in_array($device, ['desktop', 'tablet', 'mobile'], true) ? $device : null;
    }
}
