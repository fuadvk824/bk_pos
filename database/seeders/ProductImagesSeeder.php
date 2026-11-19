<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;


class ProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');

        $folder = 'products';

        $updated = 0;
        $skipped = 0;
        $failed = 0;

        // Ambil produk yang belum memiliki gambar
        $products = DB::table('products')
            ->where(function ($query) {
                $query->whereNull('image')
                    ->orWhere('image', '');
            })
            ->get(['id', 'product_code']);

        foreach ($products as $product) {

            $productCode = $product->product_code;

            // Gambar sumber berdasarkan product_code
            $oldPath = $folder . '/' . $productCode . '.webp';

            // Pastikan gambar tersedia
            if (!$disk->exists($oldPath)) {
                $skipped++;
                continue;
            }

            // Buat nama file sesuai ImageUploadService
            do {
                $filename = $productCode
                    . '-'
                    . now()->format('Ymd')
                    . Str::upper(Str::random(3))
                    . '.webp';

                $newPath = $folder . '/' . $filename;
            } while ($disk->exists($newPath));

            try {

                // Pindahkan / rename gambar
                if (!$disk->move($oldPath, $newPath)) {
                    throw new \RuntimeException(
                        "Gagal memindahkan gambar: {$oldPath}"
                    );
                }

                try {
                    // Update database
                    DB::table('products')
                        ->where('id', $product->id)
                        ->update([
                            'image' => $newPath,
                            'updated_at' => now(),
                        ]);

                    $updated++;

                    $this->command->info(
                        "UPDATED: {$productCode} -> {$newPath}"
                    );
                } catch (Throwable $e) {

                    // Jika update database gagal,
                    // kembalikan nama file seperti semula.
                    $disk->move($newPath, $oldPath);

                    throw $e;
                }
            } catch (Throwable $e) {

                $failed++;

                $this->command->error(
                    "FAILED: {$productCode} - {$e->getMessage()}"
                );
            }
        }

        $this->command->newLine();

        $this->command->info('========== HASIL SYNC GAMBAR ==========');
        $this->command->info("Berhasil diperbarui : {$updated}");
        $this->command->warn("Dilewati            : {$skipped}");
        $this->command->error("Gagal               : {$failed}");
        $this->command->info('======================================');
    }
}
