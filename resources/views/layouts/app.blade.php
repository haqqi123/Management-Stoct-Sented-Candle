<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Scented Candle MS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #8B5CF6;
            --primary-dark: #7C3AED;
            --primary-light: #A78BFA;
            --secondary: #F59E0B;
            --accent: #EC4899;
            --success: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
            --bg-dark: #0F172A;
            --bg-sidebar: #1E293B;
            --bg-card: #1E293B;
            --bg-body: #0F172A;
            --text-primary: #F1F5F9;
            --text-secondary: #94A3B8;
            --border-color: rgba(139, 92, 246, 0.15);
            --sidebar-width: 270px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--bg-sidebar) 0%, #162032 100%);
            border-right: 1px solid var(--border-color);
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .sidebar-brand .brand-text small {
            font-weight: 400;
            font-size: 0.7rem;
            color: var(--text-secondary);
            display: block;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-label {
            padding: 0.5rem 1.5rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.7rem 1.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
            gap: 0.75rem;
            font-size: 0.9rem;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            color: var(--text-primary);
            background: rgba(139, 92, 246, 0.08);
            border-left-color: var(--primary);
        }

        .menu-item.active {
            color: var(--primary-light);
            background: rgba(139, 92, 246, 0.12);
            border-left-color: var(--primary);
            font-weight: 600;
        }

        .menu-item i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .menu-item.logout-item {
            color: var(--danger);
            margin-top: 1rem;
            border-top: 1px solid var(--border-color);
            padding-top: 1rem;
        }

        .menu-item.logout-item:hover {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .top-navbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-secondary);
        }

        .top-navbar .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 1.3rem;
            cursor: pointer;
        }

        /* Content Area */
        .content-area {
            padding: 1.5rem;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            font-weight: 600;
            padding: 1rem 1.25rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        /* Stat Cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.25rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(139, 92, 246, 0.15);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        /* Tables */
        .table {
            color: var(--text-primary);
        }

        .table thead th {
            background: rgba(139, 92, 246, 0.1);
            border-bottom: 2px solid var(--border-color);
            color: var(--primary-light);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.75rem;
        }

        .table tbody td {
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: rgba(139, 92, 246, 0.05);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
            background: linear-gradient(135deg, var(--primary-dark), #6D28D9);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #DC2626);
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning), #D97706);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
        }

        .btn-warning:hover {
            color: #fff;
        }

        .btn-info {
            background: linear-gradient(135deg, #06B6D4, #0891B2);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
        }

        .btn-info:hover {
            color: #fff;
        }

        /* Forms */
        .form-control, .form-select {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
            color: var(--text-primary);
        }

        .form-label {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
        }

        .form-select option {
            background: var(--bg-dark);
            color: var(--text-primary);
        }

        /* Badges */
        .badge-stock-low {
            background: rgba(239, 68, 68, 0.15);
            color: #FCA5A5;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .badge-stock-ok {
            background: rgba(16, 185, 129, 0.15);
            color: #6EE7B7;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        /* DataTables Dark Theme */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(15, 23, 42, 0.6) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            border-radius: 8px !important;
            padding: 0.4rem 0.6rem !important;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_info {
            color: var(--text-secondary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
            border: 1px solid var(--border-color) !important;
            background: transparent !important;
            border-radius: 8px !important;
            margin: 0 2px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important;
            color: #fff !important;
            border-color: var(--primary) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(139, 92, 246, 0.2) !important;
            color: var(--text-primary) !important;
            border-color: var(--primary) !important;
        }

        /* Alert styling */
        .alert {
            border-radius: 12px;
            border: none;
        }

        /* Page header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h4 {
            margin: 0;
            font-weight: 700;
        }

        /* Product image */
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--border-color);
        }

        .product-img-lg {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            border: 2px solid var(--border-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-fire"></i>
            </div>
            <div class="brand-text">
                Scented Candle
                <small>Management System</small>
            </div>
        </div>
        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="/dashboard" class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="menu-label mt-3">Produk</div>
            <a href="{{ route('products.index') }}" class="menu-item {{ request()->is('products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Data Produk
            </a>

            <div class="menu-label mt-3">Stok</div>
            <a href="{{ route('stocks.create') }}" class="menu-item {{ request()->is('stocks/create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Tambah Stok
            </a>
            <a href="{{ route('stocks.history') }}" class="menu-item {{ request()->is('stocks') && !request()->is('stocks/create') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat Stok
            </a>

            <div class="menu-label mt-3">Penjualan</div>
            <a href="{{ route('sales.create') }}" class="menu-item {{ request()->is('sales/create') ? 'active' : '' }}">
                <i class="bi bi-cart-plus-fill"></i> Transaksi Baru
            </a>
            <a href="{{ route('sales.index') }}" class="menu-item {{ request()->is('sales') && !request()->is('sales/create') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Riwayat Penjualan
            </a>

            <div class="menu-label mt-3">Laporan</div>
            <a href="{{ route('reports.recap') }}" class="menu-item {{ request()->is('reports/recap') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill"></i> Rekap Keuntungan
            </a>
            <a href="{{ route('reports.export-pdf') }}" class="menu-item {{ request()->is('reports/export-pdf') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
            </a>

            <form method="POST" action="/logout" id="logoutForm">
                @csrf
                <a href="#" class="menu-item logout-item" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="page-title">@yield('title', 'Dashboard')</span>
            </div>
            <div class="user-info">
                <span class="d-none d-sm-block">{{ session('user')->name ?? 'Admin' }}</span>
                <div class="user-avatar">
                    {{ strtoupper(substr(session('user')->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); color: #6EE7B7;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1) brightness(0.5);"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #FCA5A5;">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1) brightness(0.5);"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
