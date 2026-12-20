<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') - Hương Việt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f3f4f6; }
        .sidebar { width: 250px; min-height: 100vh; background-color: #111827; color: #e5e7eb; }
        .sidebar .nav-link { color: #d1d5db; border-radius: 6px; padding: 10px 14px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #b91c1c; color: #fff; }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-none d-lg-flex flex-column">
        <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fs-5 fw-bold mb-4">
            <i class="bi bi-fire text-danger me-1"></i> Hương Việt Admin
        </a>
        <ul class="nav flex-column gap-1 flex-grow-1">
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link"><i class="bi bi-receipt me-2"></i>Đơn hàng</a></li>
            <li class="nav-item"><a href="{{ route('admin.reservations.index') }}" class="nav-link"><i class="bi bi-calendar-check me-2"></i>Đặt bàn</a></li>
            @if(auth()->user()->hasRole('admin'))
                <li class="nav-item mt-2 small text-uppercase text-secondary px-2">Quản lý hệ thống</li>
                <li class="nav-item"><a href="{{ route('admin.categories.index') }}" class="nav-link"><i class="bi bi-tags me-2"></i>Danh mục</a></li>
                <li class="nav-item"><a href="{{ route('admin.dishes.index') }}" class="nav-link"><i class="bi bi-egg-fried me-2"></i>Món ăn</a></li>
                <li class="nav-item"><a href="{{ route('admin.tables.index') }}" class="nav-link"><i class="bi bi-grid-3x3-gap me-2"></i>Bàn ăn</a></li>
                <li class="nav-item"><a href="{{ route('admin.vouchers.index') }}" class="nav-link"><i class="bi bi-ticket-perforated me-2"></i>Voucher</a></li>
                <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link"><i class="bi bi-people me-2"></i>Người dùng</a></li>
                <li class="nav-item"><a href="{{ route('admin.reports.index') }}" class="nav-link"><i class="bi bi-bar-chart me-2"></i>Báo cáo</a></li>
                <li class="nav-item"><a href="{{ route('admin.settings.index') }}" class="nav-link"><i class="bi bi-gear me-2"></i>Cấu hình</a></li>
            @endif
        </ul>
        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm mt-3"><i class="bi bi-arrow-left me-1"></i>Về trang khách</a>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('page_title', 'Bảng điều khiển')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Đăng xuất</button>
                </form>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
</script>
@stack('scripts')
</body>
</html>