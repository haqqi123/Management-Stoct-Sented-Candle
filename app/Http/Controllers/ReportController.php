<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function recap(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $rekapProduk = SaleDetail::selectRaw('product_id, SUM(qty) as total_qty, SUM(subtotal) as total_omzet, SUM(keuntungan) as total_keuntungan')
            ->whereHas('sale', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            })
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $totalOmzet = $rekapProduk->sum('total_omzet');
        $totalKeuntungan = $rekapProduk->sum('total_keuntungan');

        return view('reports.recap', compact('rekapProduk', 'totalOmzet', 'totalKeuntungan', 'bulan', 'tahun'));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        // Summary
        $sales = Sale::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->latest()
            ->get();

        $totalTransaksi = $sales->count();
        $totalOmzet = $sales->sum('total_harga');
        $totalKeuntungan = $sales->sum('total_keuntungan');

        // Top 5 products
        $topProducts = SaleDetail::selectRaw('product_id, SUM(qty) as total_qty, SUM(subtotal) as total_omzet')
            ->whereHas('sale', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('product')
            ->get();

        // Rekap produk
        $rekapProduk = SaleDetail::selectRaw('product_id, SUM(qty) as total_qty, SUM(subtotal) as total_omzet')
            ->whereHas('sale', function ($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            })
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $namaBulan = Carbon::create()->month($bulan)->translatedFormat('F');

        $data = compact(
            'sales',
            'totalTransaksi',
            'totalOmzet',
            'totalKeuntungan',
            'topProducts',
            'rekapProduk',
            'bulan',
            'tahun',
            'namaBulan'
        );

        $pdf = Pdf::loadView('reports.pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        $fileName = 'laporan-' . strtolower($namaBulan) . '-' . $tahun . '.pdf';

        return $pdf->download($fileName);
    }
}
