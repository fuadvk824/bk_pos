<?php

namespace App\Console\Commands;


use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Throwable;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize';

    protected $description = 'Convert and compress images to WebP';

    public function handle(): int
    {
        $disk = Storage::disk('public');

        $manager = new ImageManager(new Driver());

        $files = $disk->allFiles('images');

        $extensions = ['jpg', 'jpeg', 'png', 'bmp', 'webp'];

        $files = array_filter($files, function ($file) use ($extensions) {

            if (str_starts_with($file, 'images/optimized/')) {
                return false;
            }

            return in_array(
                strtolower(pathinfo($file, PATHINFO_EXTENSION)),
                $extensions
            );
        });

        $total = count($files);

        if ($total === 0) {
            $this->info('Tidak ada gambar ditemukan.');
            return self::SUCCESS;
        }

        $success = 0;
        $failed = 0;
        $savedBytes = 0;

        $this->info("Total gambar: {$total}");

        foreach ($files as $index => $file) {

            try {

                $extension = strtolower(
                    pathinfo($file, PATHINFO_EXTENSION)
                );

                $relativePath = substr($file, strlen('images/'));

                $directory = dirname($relativePath);

                $filename = pathinfo(
                    $relativePath,
                    PATHINFO_FILENAME
                );

                $outputPath = 'images/optimized/' . $extension . '/'
                    . ($directory !== '.' ? $directory . '/' : '')
                    . $filename . '.webp';

                $originalSize = $disk->size($file);

                $image = $manager->decode($disk->path($file));

                // Resize maksimal 1920x1920
                $image->scaleDown(
                    width: 1920,
                    height: 1920
                );

                // Encode WebP quality 80
                $encoded = $image->encode(
                    new WebpEncoder(quality: 80)
                );

                // Simpan hasil
                $disk->put($outputPath, (string) $encoded);

                $optimizedSize = $disk->size($outputPath);

                $savedBytes += max(
                    0,
                    $originalSize - $optimizedSize
                );

                $success++;

                $percentage = $originalSize > 0
                    ? round((1 - $optimizedSize / $originalSize) * 100, 1)
                    : 0;

                $this->line(
                    sprintf(
                        '[%d/%d] %s | %.1f KB -> %.1f KB (%s%%)',
                        $index + 1,
                        $total,
                        $file,
                        $originalSize / 1024,
                        $optimizedSize / 1024,
                        $percentage
                    )
                );
            } catch (Throwable $e) {

                $failed++;

                $this->error("Gagal: {$file}");
                $this->error($e->getMessage());
            }
        }

        $this->newLine();

        $this->info('=== HASIL OPTIMASI ===');
        $this->info("Total gambar : {$total}");
        $this->info("Berhasil     : {$success}");
        $this->info("Gagal        : {$failed}");
        $this->info(
            'Total hemat  : ' . round($savedBytes / 1024 / 1024, 2) . ' MB'
        );

        return self::SUCCESS;
    }
}
