@extends('layouts.frontend')
@section('title', 'Trang chủ - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    @if($banners->isNotEmpty())
        <div class="p-5 mb-5 rounded-3 text-white shadow-sm" style="background: linear-gradient(120deg, #991b1b, #450a0a);">
            <h1 class="display-5 fw-bold">{{ $banners->first()->title }}</h1>
            <p class="lead col-md-8">{{ $banners->first()->subtitle }}</p>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('menu.index') }}" class="btn btn-warning fw-semibold">Xem thực đơn</a>
                <a href="{{ route('reservations.create') }}" class="btn btn-outline-light">Đặt bàn ngay</a>
            </div>
        </div>
    @endif

    <h4 class="fw-bold mb-3">Danh mục món ăn</h4>
    <div class="row g-3 mb-5">
        @foreach($categories as $cat)
            <div class="col-6 col-md">
                <a href="{{ route('menu.index', ['category_id' => $cat->id]) }}" class="card text-center text-decoration-none h-100 border-0 shadow-sm">
                    <div class="card-body py-3">
                        <div class="fw-semibold text-dark">{{ $cat->name }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <h4 class="fw-bold mb-3">Món nổi bật</h4>
    <div class="row g-4 mb-5">
        @foreach($featuredDishes as $dish)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-danger align-self-start mb-2">Nổi bật</span>
                        <h6 class="fw-bold"><a href="{{ route('menu.show', $dish->slug) }}" class="text-dark text-decoration-none">{{ $dish->name }}</a></h6>
                        <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($dish->description, 60) }}</p>
                        <div class="fw-bold text-danger">{{ number_format($dish->effective_price, 0, ',', '.') }}đ</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h4 class="fw-bold mb-3">Món bán chạy</h4>
    <div class="row g-4 mb-5">
        @foreach($bestSellerDishes as $dish)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold"><a href="{{ route('menu.show', $dish->slug) }}" class="text-dark text-decoration-none">{{ $dish->name }}</a></h6>
                        <div class="small text-muted mb-1">Đã bán: {{ $dish->sold_count }}</div>
                        <div class="fw-bold text-danger">{{ number_format($dish->effective_price, 0, ',', '.') }}đ</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($reviews->isNotEmpty())
        <h4 class="fw-bold mb-3">Đánh giá từ thực khách</h4>
        <div class="row g-3">
            @foreach($reviews as $rev)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-warning mb-1">{{ str_repeat('★', $rev->rating) }}</div>
                            <p class="small mb-2">"{{ $rev->comment }}"</p>
                            <div class="small text-muted">— {{ $rev->user?->name }} ({{ $rev->dish?->name }})</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection