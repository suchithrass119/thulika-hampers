<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Collection;
use App\Modules\Catalog\Models\Occasion;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class ImageService
{
    public const MAX_BYTES = 2_097_152;

    public const MAX_PIXELS = 4000;

    public const MAX_DECODED_BYTES = 48_000_000;

    /** @var list<string> */
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    public function storeForProduct(Product $product, UploadedFile $file, string $altText): ProductImage
    {
        return $this->store($file, $altText, ['product_id' => $product->id], $product->images()->count());
    }

    public function storeForCategory(Category $category, UploadedFile $file, string $altText): ProductImage
    {
        return $this->storeExclusive($file, $altText, 'category_id', $category->id);
    }

    public function storeForOccasion(Occasion $occasion, UploadedFile $file, string $altText): ProductImage
    {
        return $this->storeExclusive($file, $altText, 'occasion_id', $occasion->id);
    }

    public function storeForCollection(Collection $collection, UploadedFile $file, string $altText): ProductImage
    {
        return $this->storeExclusive($file, $altText, 'collection_id', $collection->id);
    }

    public function delete(ProductImage $image): void
    {
        $disk = Storage::disk('local');

        foreach ([$image->path, $image->thumb_path, $image->card_path] as $path) {
            if ($this->isSafeCataloguePath($path)) {
                $disk->delete($path);
            }
        }

        $image->delete();
    }

    public function deleteOrphans(): int
    {
        $removed = 0;

        ProductImage::query()
            ->whereNull('product_id')
            ->whereNull('category_id')
            ->whereNull('occasion_id')
            ->whereNull('collection_id')
            ->each(function (ProductImage $image) use (&$removed): void {
                $this->delete($image);
                $removed++;
            });

        return $removed;
    }

    /**
     * @param  'category_id'|'occasion_id'|'collection_id'  $column
     */
    private function storeExclusive(UploadedFile $file, string $altText, string $column, int $ownerId): ProductImage
    {
        $created = $this->store($file, $altText, [$column => $ownerId], 0);

        ProductImage::query()
            ->where($column, $ownerId)
            ->whereKeyNot($created->id)
            ->get()
            ->each(fn (ProductImage $existing) => $this->delete($existing));

        return $created;
    }

    /**
     * @param  array<string, int>  $owners
     */
    private function store(UploadedFile $file, string $altText, array $owners, int $sortOrder): ProductImage
    {
        $this->assertSafeUpload($file);

        $source = $this->decode($file);
        $width = imagesx($source);
        $height = imagesy($source);

        $basename = (string) Str::ulid();
        $full = 'catalogue/'.$basename.'-full.jpg';
        $card = 'catalogue/'.$basename.'-card.jpg';
        $thumb = 'catalogue/'.$basename.'-thumb.jpg';
        $written = [];

        try {
            $this->writeJpeg($source, $full, 1200);
            $written[] = $full;
            $this->writeJpeg($source, $card, 768);
            $written[] = $card;
            $this->writeJpeg($source, $thumb, 480);
            $written[] = $thumb;

            $image = new ProductImage;
            $image->product_id = $owners['product_id'] ?? null;
            $image->category_id = $owners['category_id'] ?? null;
            $image->occasion_id = $owners['occasion_id'] ?? null;
            $image->collection_id = $owners['collection_id'] ?? null;
            $image->disk = 'local';
            $image->path = $full;
            $image->card_path = $card;
            $image->thumb_path = $thumb;
            $image->alt_text = $altText;
            $image->width = $width;
            $image->height = $height;
            $image->sort_order = $sortOrder;
            $image->save();

            return $image;
        } catch (\Throwable $exception) {
            foreach ($written as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        } finally {
            imagedestroy($source);
        }
    }

    public function isSafeCataloguePath(string $path): bool
    {
        return preg_match('/^catalogue\/[0-9A-HJKMNP-TV-Z]{26}-(full|card|thumb)\.jpg$/', $path) === 1;
    }

    private function assertSafeUpload(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages(['image' => 'The image could not be uploaded.']);
        }

        if ($file->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages(['image' => 'Images must be 2 MB or smaller.']);
        }

        $path = $file->getRealPath();
        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages(['image' => 'The image could not be read.']);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);
        if (! is_string($mime) || ! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw ValidationException::withMessages(['image' => 'Use a JPEG, PNG or WebP photograph.']);
        }

        $info = @getimagesize($path);
        if ($info === false) {
            throw ValidationException::withMessages(['image' => 'The file is not a readable image.']);
        }

        [$width, $height] = $info;
        if ($width < 1 || $height < 1 || $width > self::MAX_PIXELS || $height > self::MAX_PIXELS) {
            throw ValidationException::withMessages(['image' => 'Images must be between 1 and 4000 pixels on each side.']);
        }

        if (($width * $height * 4) > self::MAX_DECODED_BYTES) {
            throw ValidationException::withMessages(['image' => 'The image is too large to process safely.']);
        }
    }

    private function decode(UploadedFile $file): \GdImage
    {
        $path = (string) $file->getRealPath();
        $data = file_get_contents($path);
        if ($data === false) {
            throw ValidationException::withMessages(['image' => 'The image could not be read.']);
        }

        $image = @imagecreatefromstring($data);
        if ($image === false) {
            throw ValidationException::withMessages(['image' => 'The image could not be decoded.']);
        }

        $trueColor = imagecreatetruecolor(imagesx($image), imagesy($image));
        if ($trueColor === false) {
            imagedestroy($image);
            throw new RuntimeException('The image could not be prepared.');
        }

        $white = imagecolorallocate($trueColor, 255, 255, 255);
        if ($white !== false) {
            imagefilledrectangle($trueColor, 0, 0, imagesx($image), imagesy($image), $white);
        }
        imagecopy($trueColor, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
        imagedestroy($image);

        return $trueColor;
    }

    private function writeJpeg(\GdImage $source, string $relativePath, int $maxWidth): void
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $targetWidth = max(1, min($width, $maxWidth));
        $targetHeight = max(1, (int) round($height * ($targetWidth / max(1, $width))));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($canvas === false) {
            throw new RuntimeException('The thumbnail could not be prepared.');
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        ob_start();
        imagejpeg($canvas, null, 82);
        $binary = (string) ob_get_clean();
        imagedestroy($canvas);

        Storage::disk('local')->put($relativePath, $binary);
    }
}
