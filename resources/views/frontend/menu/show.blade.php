@extends('layouts.frontend')
@section('title', $dish->name . ' - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    <div class="row g-4 mb-5">
        <div class="col-md-5">
            @php
                $primary = $dish->images->firstWhere('is_primary', true)?->image_path ?? 'dishes/default-dish.jpg';
                $url = file_exists(storage_path('app/public/' . $primary)) ? asset('storage/' . $primary) : 'https://placehold.co/600x400?text=' . urlencode($dish->name);
            @endphp
            <img src="{{ $url }}" class="img-fluid rounded shadow-sm w-100" style="max-height:360px;object-fit:cover;" alt="{{ $dish->name }}">
        </div>
        <div class="col-md-7">
            <span class="badge bg-light text-dark border mb-2">{{ $dish->category?->name }}</span>
            <h2 class="fw-bold">{{ $dish->name }}</h2>
            <div class="mb-2 text-warning">
                ★ {{ $avgRating ?: 'Chưa có' }} <span class="text-muted small">({{ $dish->reviews->count() }} đánh giá)</span>
            </div>
            <div class="fs-4 fw-bold text-danger mb-3">{{ number_format($dish->effective_price, 0, ',', '.') }}đ</div>
            <p class="text-muted">{{ $dish->description }}</p>
            <div class="d-flex align-items-center gap-2 mt-4">
                <input type="number" id="detail-qty" value="1" min="1" max="50" class="form-control" style="width:90px;">
                <button type="button" class="btn btn-hv btn-add-cart" data-dish-id="{{ $dish->id }}" data-qty-input="#detail-qty" @disabled(! $dish->is_available)>
                    <i class="bi bi-cart-plus me-1"></i> Thêm vào giỏ hàng
                </button>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Đánh giá món ăn</h5>
    @forelse($dish->reviews as $rev)
        <div class="card border-0 shadow-sm mb-2">
            <div class="card-body py-2">
                <strong>{{ $rev->user?->name }}</strong>
                <span class="text-warning ms-2">{{ str_repeat('★', $rev->rating) }}</span>
                <p class="mb-0 small text-muted">{{ $rev->comment }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">Chưa có đánh giá nào cho món này.</p>
    @endforelse

    @if($relatedDishes->isNotEmpty())
        <h5 class="fw-bold mt-5 mb-3">Món liên quan</h5>
        <div class="row g-3">
            @foreach($relatedDishes as $rel)
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-semibold"><a href="{{ route('menu.show', $rel->slug) }}" class="text-dark text-decoration-none">{{ $rel->name }}</a></h6>
                            <div class="fw-bold text-danger">{{ number_format($rel->effective_price, 0, ',', '.') }}đ</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection