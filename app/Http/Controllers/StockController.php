<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function create()
    {
        $products = Product::orderBy('nama_produk')->get();
        return view('stocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
        ]);

        StockHistory::create($request->all());

        // Update product stock
        $product = Product::find($request->product_id);
        $product->increment('stok', $request->jumlah);

        return redirect()->route('stocks.history')->with('success', 'Stok berhasil ditambahkan! Stok ' . $product->nama_produk . ' sekarang: ' . $product->stok);
    }

    public function index(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $histories = StockHistory::with('product')
            ->when($startDate, fn($q) => $q->whereDate('tanggal', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('tanggal', '<=', $endDate))
            ->latest()
            ->get();

        return view('stocks.index', compact('histories', 'startDate', 'endDate'));
    }
}
