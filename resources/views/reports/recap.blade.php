@extends('layouts.app')

@section('title', 'Rekap Keuntungan')

@section('content')
<div class="page-header">
    <div>
        <h4>Rekap Keuntungan Bulanan</h4>
        <p class="text-secondary">Filter laporan keuntungan berdasarkan bulan dan tahun.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reports.export-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i> Export PDF
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-4">
        <div class="card p-4">
            <form action="{{ route('reports.recap') }}" method="GET">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label" for="bulan">Bulan</label>
                        <select id="bulan" name="bulan" class="form-select">
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}" {{ $bulan == $month ? 'selected' : '' }}>{{ 
                                    
                                    \Carbon\Carbon::create()->month($month)->translatedFormat('F')
                                }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="tahun">Tahun</label>
                        <select id="tahun" name="tahun" class="form-select">
                            @foreach(range(date('Y') - 3, date('Y') + 1) as $year)
                                <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Tampilkan Rekap</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card p-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <h6 class="mb-1">Total Omzet</h6>
                    <p class="text-secondary">Ringkasan omzet bulan ini.</p>
                </div>
                <span class="badge bg-primary rounded-pill py-2 px-3">{{ number_format($totalOmzet, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card p-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <h6 class="mb-1">Total Keuntungan</h6>
                    <p class="text-secondary">Total keuntungan dari penjualan.</p>
                </div>
                <span class="badge bg-success rounded-pill py-2 px-3">{{ number_format($totalKeuntungan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Rekap Produk</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="reportRecapTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th class="text-end">Qty Terjual</th>
                        <th class="text-end">Omzet</th>
                        <th class="text-end">Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapProduk as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->nama_produk ?? 'Produk tidak ditemukan' }}</td>
                            <td class="text-end">{{ $item->total_qty }}</td>
                            <td class="text-end">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item->total_keuntungan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data untuk periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#reportRecapTable').DataTable({
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    });
</script>
@endpush
