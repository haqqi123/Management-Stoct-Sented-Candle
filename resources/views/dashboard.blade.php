@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h4 class="mb-1">Overview</h4>
        <p class="text-secondary mb-0">Statistik dan performa bisnis Anda</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label mb-1">Total Produk</div>
                    <div class="stat-value">{{ $totalProducts }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(139, 92, 246, 0.15); color: var(--primary-light);">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label mb-1">Total Stok Keseluruhan</div>
                    <div class="stat-value">{{ $totalStock }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #6EE7B7;">
                    <i class="bi bi-stack"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label mb-1">Penjualan Bulan Ini</div>
                    <div class="stat-value">Rp {{ number_format($salesThisMonth, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #93C5FD;">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label mb-1">Keuntungan Bulan Ini</div>
                    <div class="stat-value text-success">Rp {{ number_format($profitThisMonth, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #FCD34D;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Grafik Penjualan & Keuntungan (12 Bulan)</h6>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">Top 5 Produk Terlaris</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: rgba(15, 23, 42, 0.5);">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Omzet</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($item->product->foto)
                                            <img src="{{ Storage::url($item->product->foto) }}" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                                {{ substr($item->product->nama_produk, 0, 2) }}
                                            </div>
                                        @endif
                                        <div style="font-size: 0.85rem; font-weight: 500;">{{ $item->product->nama_produk }}</div>
                                    </div>
                                </td>
                                <td class="text-center" style="font-size: 0.85rem;">{{ $item->total_qty }}</td>
                                <td class="text-end" style="font-size: 0.85rem;">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary py-4" style="font-size: 0.85rem;">Belum ada data penjualan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockProducts->count() > 0)
<div class="card border-warning" style="border: 1px solid rgba(245, 158, 11, 0.5);">
    <div class="card-header bg-warning text-dark d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <h6 class="mb-0 text-dark">Peringatan: Stok Menipis (<= 10)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Aroma</th>
                        <th>Harga Jual</th>
                        <th class="text-center">Sisa Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($product->foto)
                                    <img src="{{ Storage::url($product->foto) }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                @else
                                    <div class="rounded bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; font-size: 0.8rem;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                                <span style="font-weight: 500;">{{ $product->nama_produk }}</span>
                            </div>
                        </td>
                        <td>{{ $product->aroma }}</td>
                        <td>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge bg-danger rounded-pill px-3">{{ $product->stok }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('stocks.create') }}?product_id={{ $product->id }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Restock
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Data dari PHP
        const labels = {!! json_encode(array_reverse($chartLabels)) !!};
        const salesData = {!! json_encode(array_reverse($chartSales)) !!};
        const profitsData = {!! json_encode(array_reverse($chartProfits)) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Penjualan (Omzet)',
                        data: salesData,
                        backgroundColor: 'rgba(139, 92, 246, 0.7)',
                        borderColor: 'rgb(139, 92, 246)',
                        borderWidth: 1,
                        borderRadius: 6,
                        order: 2
                    },
                    {
                        label: 'Keuntungan Bersih',
                        data: profitsData,
                        type: 'line',
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        borderColor: 'rgb(16, 185, 129)',
                        borderWidth: 3,
                        pointBackgroundColor: 'rgb(16, 185, 129)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgb(16, 185, 129)',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.3,
                        fill: true,
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#94A3B8',
                            font: {
                                family: "'Segoe UI', system-ui, sans-serif"
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(139, 92, 246, 0.2)',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94A3B8',
                            callback: function(value, index, values) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + 'Jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000) + 'k';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94A3B8'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
