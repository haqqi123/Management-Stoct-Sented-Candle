<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // Statistics
        $totalProducts = Product::count();
        $totalStock = Product::sum('stok');
        $salesThisMonth = Sale::whereMonth('tanggal', $now->month)
            ->whereYear('tanggal', $now->year)
            ->sum('total_harga');
        $profitThisMonth = Sale::whereMonth('tanggal', $now->month)
            ->whereYear('tanggal', $now->year)
            ->sum('total_keuntungan');

        // Monthly sales & profit chart data (last 12 months)
        $chartLabels = [];
        $chartSales = [];
        $chartProfits = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->translatedFormat('M Y');
            $chartSales[] = Sale::whereMonth('tanggal', $date->month)
                ->whereYear('tanggal', $date->year)
                ->sum('total_harga');
            $chartProfits[] = Sale::whereMonth('tanggal', $date->month)
                ->whereYear('tanggal', $date->year)
                ->sum('total_keuntungan');
        }

        // Top 5 best selling products
        $topProducts = SaleDetail::selectRaw('product_id, SUM(qty) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('product')
            ->get();

        // Low stock products (stock <= 10)
        $lowStockProducts = Product::where('stok', '<=', 10)->orderBy('stok')->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'salesThisMonth',
            'profitThisMonth',
            'chartLabels',
            'chartSales',
            'chartProfits',
            'topProducts',
            'lowStockProducts'
        ));
    }
}
