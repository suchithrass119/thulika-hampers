<?php

namespace App\Modules\Catalog\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Support\DashboardData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardData $data): View
    {
        $this->authorize('viewAny', Product::class);

        $hour = (int) now()->timezone(config('app.timezone'))->format('G');
        $name = trim((string) $request->user()?->name);
        $firstName = $name === '' ? 'Admin' : explode(' ', $name)[0];

        return view('admin.dashboard', [
            'administratorName' => $firstName,
            'greeting' => $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening'),
            'todayLabel' => now()->timezone(config('app.timezone'))->format('l, d F Y'),
            ...$data->gather(),
        ]);
    }
}
