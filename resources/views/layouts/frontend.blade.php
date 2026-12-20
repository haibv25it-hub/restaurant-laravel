<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nhà Hàng Hương Việt')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --hv-primary: #b91c1c;
            --hv-primary-dark: #991b1b;
            --hv-accent: #f59e0b;
        }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background-color: #faf9f6; }
        .navbar-brand { font-weight: 700; color: var(--hv-primary) !important; }
        .btn-hv { background-color: var(--hv-primary); color: #fff; border-color: var(--hv-primary); }
        .btn-hv:hover { background-color: var(--hv-primary-dark); color: #fff; }
        .footer-hv { background-color: #1f2937; color: #e5e7eb; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-fire me-1"></i> Hương Việt
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('menu.index') }}">Thực đơn</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reservations.create') }}">Đặt bàn</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact.create') }}">Liên hệ</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-danger position-relative">
                        <i class="bi bi-cart3"></i>
                        <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                        </span>
                    </a>
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->hasRole('admin', 'staff'))
                                    <li><a class="dropdown-item fw-semibold text-danger" href="{{ route('admin.dashboard') }}">Trang quản trị</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.reservations') }}">Lịch sử đặt bàn</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Hồ sơ cá nhân</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-hv">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container mt-3">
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
        </div>
        @yield('content')
    </main>

    <footer class="footer-hv py-4 mt-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-5">
                    <h5 class="text-white">Nhà Hàng Hương Việt</h5>
                    <p class="small mb-1"><i class="bi bi-geo-alt me-1"></i> 120 Nguyễn Văn Linh, Hải Châu, Đà Nẵng</p>
                    <p class="small mb-1"><i class="bi bi-telephone me-1"></i> 0236 3888 999</p>
                    <p class="small mb-0"><i class="bi bi-clock me-1"></i> 08:00 - 22:30 (Tất cả các ngày)</p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white">Liên kết nhanh</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a href="{{ route('menu.index') }}" class="text-decoration-none text-light">Thực đơn</a></li>
                        <li><a href="{{ route('reservations.create') }}" class="text-decoration-none text-light">Đặt bàn trực tuyến</a></li>
                        <li><a href="{{ route('contact.create') }}" class="text-decoration-none text-light">Liên hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-3 text-md-end small">
                    <p class="mb-0">© {{ date('Y') }} Nhà Hàng Hương Việt</p>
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
    <script>
$(document).on('click', '.btn-add-cart', function () {
    const dishId = $(this).data('dish-id');
    const qtySelector = $(this).data('qty-input');
    const qty = qtySelector ? parseInt($(qtySelector).val(), 10) || 1 : 1;

    $.post("{{ route('cart.add') }}", { dish_id: dishId, quantity: qty }, function (res) {
        if (res.success) {
            $('#cart-badge').text(res.data.total_quantity);
            Swal.fire({ icon: 'success', title: res.message, timer: 1300, showConfirmButton: false });
        }
    }).fail(function (xhr) {
        const msg = xhr.responseJSON?.message || 'Không thể thêm vào giỏ hàng.';
        Swal.fire({ icon: 'error', title: msg });
    });
});
</script>
    @stack('scripts')
</body>
</html>