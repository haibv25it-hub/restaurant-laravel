<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nhà Hàng Hương Việt')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --hv-primary: #8b1e1e;
            --hv-gold: #c59b27;
            --hv-bg: #faf7f2;
        }
        body { background-color: var(--hv-bg); color: #222; }
        .navbar-hv { background-color: #1f1412; }
        .btn-hv { background-color: var(--hv-primary); color: #fff; border: none; }
        .btn-hv:hover { background-color: #6e1515; color: #fff; }
        .text-gold { color: var(--hv-gold); }
        footer { background-color: #1f1412; color: #e5ded7; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-hv sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-gold" href="{{ route('home') }}">
            <i class="bi bi-cup-hot-fill me-1"></i> Hương Việt
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu.index') }}">Thực đơn</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('reservation.create') }}">Đặt bàn</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact.create') }}">Liên hệ</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-sm position-relative">
                    <i class="bi bi-cart3"></i> Giỏ hàng
                    <span id="cart-count-badge" class="badge bg-warning text-dark ms-1">0</span>
                </a>
                @auth
                    @php $role = auth()->user()->role instanceof \App\Enums\UserRole ? auth()->user()->role->value : auth()->user()->role; @endphp
                    @if(in_array($role, ['admin', 'staff'], true))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm text-dark">Quản trị</a>
                    @else
                        <a href="{{ route('account.index') }}" class="btn btn-outline-warning btn-sm">Tài khoản</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-hv">Đăng ký</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</main>

<footer class="py-4 mt-5">
    <div class="container small">
        <div class="row g-3">
            <div class="col-md-5">
                <h6 class="text-gold fw-bold">Nhà Hàng Hương Việt</h6>
                <p class="mb-1">Địa chỉ: 128 Bạch Đằng, Hải Châu, Đà Nẵng</p>
                <p class="mb-0">Giờ mở cửa: 08:00 - 22:30 (Thứ 2 - Chủ nhật)</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-gold fw-bold">Hỗ trợ</h6>
                <p class="mb-1">Hotline: 0236 3888 999</p>
                <p class="mb-0">Email: lienhe@huongviet.vn</p>
            </div>
            <div class="col-md-3 text-md-end">
                <p class="mb-0">© {{ date('Y') }} Hương Việt</p>
            </div>
        </div>
    </div>
</footer>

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