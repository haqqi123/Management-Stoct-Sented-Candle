@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Tambah Produk Baru</h4>
        <p class="text-secondary mb-0">Masukkan detail informasi produk Scented Candle</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-secondary" style="background: rgba(148, 163, 184, 0.2); color: var(--text-primary); border: 1px solid var(--border-color);">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Lavender Dream" required>
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aroma <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('aroma') is-invalid @enderror" name="aroma" value="{{ old('aroma') }}" placeholder="Contoh: Lavender & Vanilla" required>
                            @error('aroma')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Harga Modal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text border-secondary bg-dark text-white">Rp</span>
                                <input type="number" class="form-control @error('harga_modal') is-invalid @enderror" name="harga_modal" value="{{ old('harga_modal') }}" min="0" placeholder="0" required>
                            </div>
                            @error('harga_modal')
                                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text border-secondary bg-dark text-white">Rp</span>
                                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" name="harga_jual" value="{{ old('harga_jual') }}" min="0" placeholder="0" required>
                            </div>
                            @error('harga_jual')
                                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Produk</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto" accept="image/*" id="fotoInput">
                            <div class="form-text text-secondary mt-1">Format: JPG, PNG, GIF (Max 2MB)</div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <div class="mt-3 text-center d-none" id="imagePreviewContainer">
                                <img id="imagePreview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px; background: rgba(15, 23, 42, 0.5); border-color: var(--border-color);">
                            </div>
                        </div>
                    </div>

                    <hr style="border-color: var(--border-color); margin: 2rem 0;">

                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn" style="background: rgba(148, 163, 184, 0.1); color: var(--text-primary);">Reset</button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-4 mt-4 mt-xl-0 d-none d-xl-block">
        <div class="card bg-transparent border-0 shadow-none">
            <div class="card-body p-0">
                <div class="alert mb-0" style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2);">
                    <h6 class="text-primary-light mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Tambahan</h6>
                    <ul class="text-secondary mb-0 ps-3" style="font-size: 0.9rem; line-height: 1.6;">
                        <li class="mb-2"><strong>Harga Modal</strong> digunakan untuk menghitung keuntungan secara otomatis pada laporan penjualan.</li>
                        <li class="mb-2"><strong>Stok</strong> akan berkurang secara otomatis saat terjadi transaksi penjualan.</li>
                        <li>Gunakan foto dengan resolusi 1:1 (persegi) agar tampilan lebih rapi di katalog.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreviewContainer').classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            document.getElementById('imagePreviewContainer').classList.add('d-none');
        }
    });
</script>
@endpush
