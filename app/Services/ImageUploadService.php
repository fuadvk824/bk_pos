<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Format;

use RuntimeException;

class ImageUploadService
{
    public function upload(
        UploadedFile $file,
        string $productCode,
        ?string $oldPath = null
    ): string {

        $folder = 'products';

        $filename = $productCode
            . '-'
            . now()->format('Ymd')
            . Str::upper(Str::random(3))
            . '.webp';

        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decodeSplFileInfo($file);

        $image->scaleDown(width: 1200);

        $encoded = $image->encodeUsingFormat(
            Format::WEBP,
            quality: 80
        );

        $newPath = $folder . '/' . $filename;

        $saved = Storage::disk('public')->put(
            $newPath,
            (string) $encoded
        );

        if (!$saved) {
            throw new RuntimeException('Gagal menyimpan gambar produk.');
        }

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {

            $oldFolder = $folder . '/old';

            Storage::disk('public')->makeDirectory($oldFolder);

            $oldFilename = basename($oldPath);

            Storage::disk('public')->move(
                $oldPath,
                $oldFolder . '/' . $oldFilename
            );
        }

        return $newPath;
    }
}
