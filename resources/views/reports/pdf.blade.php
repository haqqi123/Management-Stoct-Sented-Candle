<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; font-size: 12px; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .header p { margin: 5px 0; }
        .summary { margin-bottom: 20px; }
        .summary-table, .sales-table, .product-table {
            width: 100%; border-collapse: collapse; margin-bottom: 20px;
        }
        .summary-table td, .sales-table th, .sales-table td, .product-table th, .product-table td {
            border: 1px solid #ddd; padding: 8px;
        }
        .summary-table th, .sales-table th, .product-table th { background: #f2f2f2; }
        .text-right { text-align: right; }
        .small { font-size: 11px; color: #555; }
        .page-footer { margin-top: 30px; font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Laporan Bulanan Scented Candle</h2>
            <p>Bulan: {{ $namaBulan }} {{ $tahun }}</p>
            <p class="small">Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</p>
        </div>

        <table class="summary-table">
            <tr>
                <th>Ringkasan</th>
                <th class="text-right">Nilai</th>
            </tr>
            <tr>
                <td>Total Transaksi</td>
                <td class="text-right">{{ $totalTransaksi }}</td>
            </tr>
            <tr>
                <td>Total Omzet</td>
                <td class="text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Keuntungan</td>
                <td class="text-right">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</td>
            </tr>
        </table>

        <h4>Top 5 Produk Terlaris</h4>
        <table class="product-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th class="text-right">Qty Terjual</th>
                    <th class="text-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product->nama_produk ?? 'Produk tidak ditemukan' }}</td>
                        <td class="text-right">{{ $item->total_qty }}</td>
                        <td class="text-right">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Detail Penjualan</h4>
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->tanggal->translatedFormat('d F Y') }}</td>
                        <td class="text-right">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4>Rekap Produk</h4>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-right">Qty Terjual</th>
                    <th class="text-right">Omzet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapProduk as $item)
                    <tr>
                        <td>{{ $item->product->nama_produk ?? 'Produk tidak ditemukan' }}</td>
                        <td class="text-right">{{ $item->total_qty }}</td>
                        <td class="text-right">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="page-footer">
            <p>Dicetak oleh Scented Candle Management System.</p>
        </div>
    </div>
</body>
</html>
