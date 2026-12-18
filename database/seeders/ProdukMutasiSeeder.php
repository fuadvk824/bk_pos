<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Store;
use App\Models\Product;
use Carbon\Carbon;
use Throwable;

class ProdukMutasiSeeder extends Seeder
{
    private array $transfers = [
        [
            'source_store'      => 'STORE_A',
            'destination_store' => 'STORE_B',
            'product_code'      => 'PRODUK_Z',
            'quantity'          => 3,
        ],
    ];

    public function run(): void
    {
        foreach ($this->transfers as $transfer) {

            try {

                DB::transaction(function () use ($transfer) {

                    $sourceStore = Store::where(
                        'store_code',
                        $transfer['source_store']
                    )->first();

                    $destinationStore = Store::where(
                        'store_code',
                        $transfer['destination_store']
                    )->first();

                    if (!$sourceStore) {
                        throw new \Exception(
                            "Store asal tidak ditemukan: {$transfer['source_store']}"
                        );
                    }

                    if (!$destinationStore) {
                        throw new \Exception(
                            "Store tujuan tidak ditemukan: {$transfer['destination_store']}"
                        );
                    }

                    if ($sourceStore->id === $destinationStore->id) {
                        throw new \Exception(
                            'Store asal dan tujuan tidak boleh sama.'
                        );
                    }

                    $product = Product::where(
                        'product_code',
                        $transfer['product_code']
                    )->first();

                    if (!$product) {
                        throw new \Exception(
                            "Produk tidak ditemukan: {$transfer['product_code']}"
                        );
                    }

                    $quantity = (int) $transfer['quantity'];

                    if ($quantity <= 0) {
                        throw new \Exception(
                            'Quantity harus lebih dari 0.'
                        );
                    }

                    $sourceProductStore = DB::table('product_store')
                        ->where('product_id', $product->id)
                        ->where('store_id', $sourceStore->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$sourceProductStore) {
                        throw new \Exception(
                            "Produk {$product->product_code} tidak tersedia di store asal {$sourceStore->store_code}."
                        );
                    }

                 
                    if ($sourceProductStore->stock < $quantity) {
                        throw new \Exception(
                            "Stock {$product->product_code} di {$sourceStore->store_code} tidak cukup. "
                            . "Stock tersedia: {$sourceProductStore->stock}, "
                            . "diminta: {$quantity}."
                        );
                    }

                    $now = Carbon::now();

                    DB::table('product_store')
                        ->where('id', $sourceProductStore->id)
                        ->update([
                            'stock'      => $sourceProductStore->stock - $quantity,
                            'updated_at' => $now,
                        ]);

                    $destinationProductStore = DB::table('product_store')
                        ->where('product_id', $product->id)
                        ->where('store_id', $destinationStore->id)
                        ->lockForUpdate()
                        ->first();

                    if ($destinationProductStore) {

                        DB::table('product_store')
                            ->where('id', $destinationProductStore->id)
                            ->update([
                                'stock' => $destinationProductStore->stock + $quantity,
                                'updated_at' => $now,
                            ]);

                        $this->info(
                            "UPDATE: {$product->product_code} "
                            . "{$sourceStore->store_code} → "
                            . "{$destinationStore->store_code} "
                            . "| qty: {$quantity}"
                        );

                    } else {

                        DB::table('product_store')->insert([
                            'product_id' => $product->id,
                            'store_id'   => $destinationStore->id,
                            'stock'      => $quantity,

                            'price_all'  => $sourceProductStore->price_all,
                            'price'      => $sourceProductStore->price,
                            'discount'   => $sourceProductStore->discount,

                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);

                        $this->info(
                            "INSERT: {$product->product_code} "
                            . "{$sourceStore->store_code} → "
                            . "{$destinationStore->store_code} "
                            . "| qty: {$quantity}"
                        );
                    }

                    $totalStock = DB::table('product_store')
                        ->where('product_id', $product->id)
                        ->sum('stock');

                    Product::where('id', $product->id)
                        ->update([
                            'stock_all' => $totalStock,
                            'updated_at' => $now,
                        ]);

                    $this->info(
                        "Stock total {$product->product_code}: {$totalStock}"
                    );
                });

            } catch (Throwable $e) {

                $this->error(
                    "TRANSFER GAGAL: "
                    . "{$transfer['source_store']} → "
                    . "{$transfer['destination_store']} | "
                    . "{$transfer['product_code']} | "
                    . $e->getMessage()
                );
            }
        }

        $this->info('ProductTransferSeeder selesai.');
    }

    private function info(string $message): void
    {
        if ($this->command) {
            $this->command->info($message);
        }
    }

    private function error(string $message): void
    {
        if ($this->command) {
            $this->command->error($message);
        }
    }
}