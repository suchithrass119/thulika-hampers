<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class AccountController extends Controller
{
    public function settings(Request $request): View
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        return view('admin.account.settings', ['user' => $user]);
    }

    public function security(Request $request): View
    {
        $user = $request->user();
        abort_unless($user !== null, 403);

        return view('admin.account.security', [
            'user' => $user,
            'enabled' => $user->hasEnabledTwoFactorAuthentication(),
        ]);
    }
}
