<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Catalog\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class MediaController
{
    public function show(Request $request, string $image, string $size, ImageService $images): StreamedResponse
    {
        abort_unless(in_array($size, ['thumb', 'card', 'full'], true), 404);
        abort_unless(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $image) === 1, 404);

        $record = ProductImage::query()->where('public_id', $image)->with(['product', 'category'])->firstOrFail();
        $user = $request->user();
        $admin = $user !== null
            && $user->is_active
            && $user->isAdministrator()
            && $user->hasEnabledTwoFactorAuthentication();

        if (! $admin) {
            if ($record->product !== null && ! $record->product->isPublic()) {
                abort(404);
            }
            if ($record->category !== null && ! $record->category->isPublic()) {
                abort(404);
            }
            if ($record->product === null && $record->category === null) {
                abort(404);
            }
        }

        $path = match ($size) {
            'thumb' => $record->thumb_path,
            'full' => $record->path,
            default => $record->card_path,
        };

        abort_unless($record->disk === 'local', 404);
        abort_unless($images->isSafeCataloguePath($path), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Content-Type' => 'image/jpeg',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
            'Content-Disposition' => 'inline',
        ]);
    }
}
