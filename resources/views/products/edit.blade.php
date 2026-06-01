@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Edit Produk</h4>
        <p class="text-secondary mb-0">Perbarui informasi produk: {{ $product->nama_produk }}</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-secondary" style="background: rgba(148, 163, 184, 0.2); color: var(--text-primary); border: 1px solid var(--border-color);">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aroma <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('aroma') is-invalid @enderror" name="aroma" value="{{ old('aroma', $product->aroma) }}" required>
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
                                <input type="number" class="form-control @error('harga_modal') is-invalid @enderror" name="harga_modal" value="{{ old('harga_modal', intval($product->harga_modal)) }}" min="0" required>
                            </div>
                            @error('harga_modal')
                                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text border-secondary bg-dark text-white">Rp</span>
                                <input type="number" class="form-control @error('harga_jual') is-invalid @enderror" name="harga_jual" value="{{ old('harga_jual', intval($product->harga_jual)) }}" min="0" required>
                            </div>
                            @error('harga_jual')
                                <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>
                            <div class="form-text text-secondary mt-1">Gunakan menu 'Tambah Stok' untuk rekam jejak yang lebih baik.</div>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Produk</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto" accept="image/*" id="fotoInput">
                            <div class="form-text text-secondary mt-1">Biarkan kosong jika tidak ingin mengubah foto.</div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <div class="mt-3 text-center {{ !$product->foto ? 'd-none' : '' }}" id="imagePreviewContainer">
                                <p class="mb-2 text-secondary" style="font-size: 0.8rem;">Preview:</p>
                                <img id="imagePreview" src="{{ $product->foto ? Storage::url($product->foto) : '' }}" alt="Preview" class="img-thumbnail" style="max-height: 200px; background: rgba(15, 23, 42, 0.5); border-color: var(--border-color);">
                            </div>
                        </div>
                    </div>

                    <hr style="border-color: var(--border-color); margin: 2rem 0;">

                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Perbarui Produk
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
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreviewContainer').classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
