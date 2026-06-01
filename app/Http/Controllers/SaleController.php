<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected SaleService $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function create()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama_produk')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            $sale = $this->saleService->createSale($request->all());
            return redirect()->route('sales.show', $sale->id)->with('success', 'Transaksi berhasil disimpan! Invoice: ' . $sale->invoice_number);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function index()
    {
        $sales = Sale::latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $sale->load('saleDetails.product');
        return view('sales.show', compact('sale'));
    }
}
