<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;


class Barcode extends Seeder
{
    public function run(): void
    {
        Product::where(function ($query) {
            $query->whereNull('barcode')
                  ->orWhere('barcode', '');
        })->each(function ($product) {

            $product->update([
                'barcode' => 'BKPOS:PRD:' . $product->id,
            ]);

        });

        $this->info('BarcodeSeeder selesai.');
    }

    private function info(string $message): void
    {
        if ($this->command) {
            $this->command->info($message);
        }
    }
}
