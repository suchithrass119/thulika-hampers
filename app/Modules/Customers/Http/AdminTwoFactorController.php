<?php

namespace App\Modules\Customers\Http;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class AdminTwoFactorController
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        return view('admin.two-factor', [
            'user' => $user,
            'enabled' => $user->hasEnabledTwoFactorAuthentication(),
        ]);
    }
}
