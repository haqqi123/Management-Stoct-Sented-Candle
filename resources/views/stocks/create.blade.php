@extends('layouts.app')

@section('title', 'Tambah Stok')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Tambah Stok Produk</h4>
        <p class="text-secondary mb-0">Update jumlah stok produk yang tersedia</p>
    </div>
    <a href="{{ route('stocks.history') }}" class="btn btn-secondary" style="background: rgba(148, 163, 184, 0.2); color: var(--text-primary); border: 1px solid var(--border-color);">
        <i class="bi bi-clock-history me-1"></i> Riwayat Stok
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('stocks.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" name="product_id" id="productSelect" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-stok="{{ $product->stok }}" {{ (old('product_id') == $product->id || request('product_id') == $product->id) ? 'selected' : '' }}>
                                    {{ $product->nama_produk }} (Stok saat ini: {{ $product->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Jumlah Penambahan Stok <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text border-secondary bg-dark text-white"><i class="bi bi-plus-circle"></i></span>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" name="jumlah" id="jumlahInput" value="{{ old('jumlah') }}" min="1" required>
                            </div>
                            @error('jumlah')
                                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Estimasi Stok Akhir</label>
                        <div class="p-3 rounded text-center fs-4 fw-bold text-success" id="estimasiStok" style="background: rgba(16, 185, 129, 0.1); border: 1px dashed rgba(16, 185, 129, 0.5);">
                            -
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" name="keterangan" rows="3" placeholder="Contoh: Restock dari supplier A">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr style="border-color: var(--border-color); margin: 2rem 0;">

                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn" style="background: rgba(148, 163, 184, 0.1); color: var(--text-primary);">Reset</button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('productSelect');
        const jumlahInput = document.getElementById('jumlahInput');
        const estimasiStok = document.getElementById('estimasiStok');

        function calculateEstimasi() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            
            if (selectedOption.value && jumlahInput.value) {
                const stokAwal = parseInt(selectedOption.getAttribute('data-stok')) || 0;
                const jumlahTambah = parseInt(jumlahInput.value) || 0;
                const total = stokAwal + jumlahTambah;
                
                estimasiStok.innerHTML = `${stokAwal} + ${jumlahTambah} = ${total} Pcs`;
            } else {
                estimasiStok.innerHTML = '-';
            }
        }

        productSelect.addEventListener('change', calculateEstimasi);
        jumlahInput.addEventListener('input', calculateEstimasi);
        
        // Initial calculation if values exist (e.g., old input)
        calculateEstimasi();
    });
</script>
@endpush
