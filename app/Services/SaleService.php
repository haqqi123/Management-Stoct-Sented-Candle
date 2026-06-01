<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaleService
{
    public function generateInvoiceNumber(): string
    {
        $today = Carbon::now()->format('Ymd');
        $lastSale = Sale::where('invoice_number', 'like', "INV-{$today}-%")
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->invoice_number, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "INV-{$today}-{$newNumber}";
    }

    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $totalHarga = 0;
            $totalKeuntungan = 0;
            $details = [];

            // Validate stock and calculate totals
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama_produk} tidak mencukupi. Stok tersedia: {$product->stok}");
                }

                $subtotal = $product->harga_jual * $item['qty'];
                $keuntungan = ($product->harga_jual - $product->harga_modal) * $item['qty'];

                $totalHarga += $subtotal;
                $totalKeuntungan += $keuntungan;

                $details[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga_jual' => $product->harga_jual,
                    'harga_modal' => $product->harga_modal,
                    'subtotal' => $subtotal,
                    'keuntungan' => $keuntungan,
                ];

                // Deduct stock
                $product->decrement('stok', $item['qty']);
            }

            // Create sale
            $sale = Sale::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'tanggal' => $data['tanggal'] ?? Carbon::now()->toDateString(),
                'total_harga' => $totalHarga,
                'total_keuntungan' => $totalKeuntungan,
            ]);

            // Create sale details
            foreach ($details as $detail) {
                $sale->saleDetails()->create($detail);
            }

            return $sale;
        });
    }
}
