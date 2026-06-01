@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Detail Produk</h4>
        <p class="text-secondary mb-0">Informasi lengkap tentang produk</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary" style="background: rgba(148, 163, 184, 0.2); color: var(--text-primary); border: 1px solid var(--border-color);">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-md-4 col-xl-3">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                @if($product->foto)
                    <img src="{{ Storage::url($product->foto) }}" class="product-img-lg mb-4" alt="{{ $product->nama_produk }}">
                @else
                    <div class="product-img-lg mx-auto mb-4 bg-secondary d-flex align-items-center justify-content-center">
                        <i class="bi bi-image display-4 text-white opacity-50"></i>
                    </div>
                @endif
                <h5 class="mb-1" style="font-weight: 700;">{{ $product->nama_produk }}</h5>
                <p class="text-primary-light mb-3"><i class="bi bi-droplet-fill me-1"></i> {{ $product->aroma }}</p>
                
                @if($product->stok <= 10)
                    <span class="badge badge-stock-low fs-6 py-2 px-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Menipis: {{ $product->stok }} Pcs</span>
                @else
                    <span class="badge badge-stock-ok fs-6 py-2 px-3"><i class="bi bi-check-circle-fill me-1"></i> Stok Aman: {{ $product->stok }} Pcs</span>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-8 col-xl-9">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">Informasi Harga & Penjualan</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(15, 23, 42, 0.5); border: 1px solid var(--border-color);">
                            <div class="text-secondary mb-1" style="font-size: 0.85rem;">Harga Modal</div>
                            <div class="fs-4 fw-bold">Rp {{ number_format($product->harga_modal, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);">
                            <div class="text-success mb-1" style="font-size: 0.85rem;">Harga Jual</div>
                            <div class="fs-4 fw-bold text-success">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2);">
                            <div class="text-warning mb-1" style="font-size: 0.85rem;">Keuntungan per Produk</div>
                            <div class="fs-4 fw-bold text-warning">Rp {{ number_format($product->harga_jual - $product->harga_modal, 0, ',', '.') }}</div>
                            <div style="font-size: 0.75rem; margin-top: 0.25rem;">Margin: {{ round((($product->harga_jual - $product->harga_modal) / $product->harga_jual) * 100) }}%</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2);">
                            <div class="text-primary-light mb-1" style="font-size: 0.85rem;">Total Terjual (All Time)</div>
                            <div class="fs-4 fw-bold text-primary-light">{{ $product->saleDetails->sum('qty') }} Pcs</div>
                            <div style="font-size: 0.75rem; margin-top: 0.25rem;">Dari {{ $product->saleDetails->count() }} transaksi</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 text-secondary" style="font-size: 0.85rem;">
                        <i class="bi bi-clock me-1"></i> Ditambahkan: {{ $product->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="col-md-6 text-secondary text-md-end" style="font-size: 0.85rem;">
                        <i class="bi bi-pencil-square me-1"></i> Terakhir diubah: {{ $product->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
