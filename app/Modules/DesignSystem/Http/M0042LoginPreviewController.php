<?php

namespace App\Modules\DesignSystem\Http;

use App\Modules\DesignSystem\M0042Design;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class M0042LoginPreviewController
{
    public function __invoke(Request $request, string $design): View
    {
        $preview = M0042Design::tryFrom($design);
        abort_unless($preview instanceof M0042Design && $preview->isLogin(), 404);

        return view($preview->view(), [
            'design' => $preview,
            'device' => $this->device($request),
        ]);
    }

    private function device(Request $request): ?string
    {
        $device = $request->query('device');

        return is_string($device) && in_array($device, ['desktop', 'tablet', 'mobile'], true) ? $device : null;
    }
}
