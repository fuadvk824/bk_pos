<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ScanProductImages extends Command
{
    protected $signature = 'products:scan-images';

    protected $description = 'Scan dan cocokkan gambar produk dengan product_code';

    public function handle()
    {
        $directory = storage_path('app/public/products');

        if (!File::isDirectory($directory)) {
            $this->error("Folder gambar tidak ditemukan: {$directory}");
            return self::FAILURE;
        }

        // Ambil data produk
        $products = DB::table('products')
            ->select('product_code', 'name')
            ->get();

        $productCodes = $products
            ->pluck('product_code')
            ->map(fn ($code) => (string) $code)
            ->all();

        // Ambil file WEBP
        $files = collect(File::files($directory))
            ->filter(fn ($file) => strtolower($file->getExtension()) === 'webp');

        $imageNames = $files
            ->map(fn ($file) => $file->getFilenameWithoutExtension())
            ->all();

        // Produk tanpa gambar
        $productsWithoutImage = $products
            ->filter(fn ($product) =>
                !in_array((string) $product->product_code, $imageNames, true)
            )
            ->sortBy('product_code');

        // Gambar tanpa produk
        $imagesWithoutProduct = $files
            ->filter(fn ($file) =>
                !in_array(
                    $file->getFilenameWithoutExtension(),
                    $productCodes,
                    true
                )
            )
            ->sortBy(fn ($file) => $file->getFilename());

        // Produk dan gambar yang cocok
        $matchedProducts = $products
            ->filter(fn ($product) =>
                in_array((string) $product->product_code, $imageNames, true)
            )
            ->sortBy('product_code');

        $this->newLine();
        $this->info('========== HASIL SCANNING GAMBAR PRODUK ==========');

        // // 1. Produk tanpa gambar
        // $this->newLine();
        // $this->warn('1. PRODUK TANPA PASANGAN GAMBAR');
        // $this->line('Total: ' . $productsWithoutImage->count());

        // if ($productsWithoutImage->isEmpty()) {
        //     $this->info('Tidak ada.');
        // } else {
        //     $this->table(
        //         ['Product Code', 'Nama Produk'],
        //         $productsWithoutImage->map(fn ($product) => [
        //             $product->product_code,
        //             $product->name,
        //         ])->values()->all()
        //     );
        // }

        // // 2. Gambar tanpa produk
        // $this->newLine();
        // $this->warn('2. GAMBAR TANPA PASANGAN PRODUK');
        // $this->line('Total: ' . $imagesWithoutProduct->count());

        // if ($imagesWithoutProduct->isEmpty()) {
        //     $this->info('Tidak ada.');
        // } else {
        //     $this->table(
        //         ['Nama File Gambar'],
        //         $imagesWithoutProduct->map(fn ($file) => [
        //             $file->getFilename(),
        //         ])->values()->all()
        //     );
        // }

        // 3. Gambar yang cocok
        $this->newLine();
        $this->info('3. GAMBAR YANG COCOK DENGAN PRODUK');
        $this->line('Total: ' . $matchedProducts->count());

        if ($matchedProducts->isEmpty()) {
            $this->warn('Belum ada pasangan yang cocok.');
        } else {
            $this->table(
                ['Product Code', 'Nama Produk', 'Nama File Gambar'],
                $matchedProducts->map(fn ($product) => [
                    $product->product_code,
                    $product->name,
                    $product->product_code . '.webp',
                ])->values()->all()
            );
        }

        $this->newLine();
        $this->info('Scanning selesai.');

        return self::SUCCESS;
    }
}
