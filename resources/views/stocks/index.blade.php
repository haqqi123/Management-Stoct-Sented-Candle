@extends('layouts.app')

@section('title', 'Riwayat Stok')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Riwayat Penambahan Stok</h4>
        <p class="text-secondary mb-0">Catatan riwayat seluruh aktivitas restock produk</p>
    </div>
    <a href="{{ route('stocks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Stok
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('stocks.history') }}" method="GET" class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" name="start_date" value="{{ request('start_date', $startDate) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" name="end_date" value="{{ request('end_date', $endDate) }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i> Filter Data
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="stocksTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="25%">Produk</th>
                        <th width="15%" class="text-center">Jumlah Ditambahkan</th>
                        <th width="40%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($histories as $index => $history)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $history->tanggal->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-primary);">{{ $history->product->nama_produk }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">Stok saat ini: {{ $history->product->stok }}</div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success px-3 py-2 fs-6">+{{ $history->jumlah }}</span>
                        </td>
                        <td>{{ $history->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#stocksTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            order: [[1, 'desc']] // Sort by date descending
        });
    });
</script>
@endpush
