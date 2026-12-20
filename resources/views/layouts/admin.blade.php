<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') - Hương Việt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background-color: #1e242b; color: #cfd8dc; }
        .sidebar a { color: #cfd8dc; text-decoration: none; padding: 10px 14px; display: block; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { background-color: #8b1e1e; color: #fff; }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3" style="width: 250px; flex-shrink: 0;">
        <div class="fw-bold text-warning fs-5 mb-4 px-2">Hương Việt Admin</div>
        @php
            $user = auth()->user();
            $role = $user?->role instanceof \App\Enums\UserRole ? $user->role->value : (string) $user?->role;
        @endphp
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="bi bi-receipt me-2"></i>Đơn hàng</a>
        <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"><i class="bi bi-calendar-check me-2"></i>Đặt bàn</a>
        @if($role === 'admin')
            <hr class="border-secondary">
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i>Danh mục</a>
            <a href="{{ route('admin.dishes.index') }}" class="{{ request()->routeIs('admin.dishes.*') ? 'active' : '' }}"><i class="bi bi-egg-fried me-2"></i>Món ăn</a>
            <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap me-2"></i>Bàn ăn</a>
            <a href="{{ route('admin.vouchers.index') }}" class="{{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}"><i class="bi bi-ticket-perforated me-2"></i>Voucher</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Người dùng</a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Thống kê</a>
            <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i>Cấu hình</a>
        @endif
        <hr class="border-secondary">
        <a href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right me-2"></i>Xem website</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Đăng xuất</button>
        </form>
    </aside>

    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">@yield('title', 'Dashboard')</h5>
            <span class="text-muted small">{{ $user?->name }} ({{ strtoupper((string) $role) }})</span>
        </header>
        <main class="p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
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