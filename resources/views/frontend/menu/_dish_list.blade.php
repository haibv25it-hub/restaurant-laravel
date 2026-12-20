<div class="row g-4">
    @forelse($dishes as $dish)
        @php
            $img = $dish->primaryImage?->image_path ?? 'dishes/default-dish.jpg';
            $imgUrl = file_exists(storage_path('app/public/' . $img)) ? asset('storage/' . $img) : 'https://placehold.co/600x400?text=' . urlencode($dish->name);
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <a href="{{ route('menu.show', $dish->slug) }}">
                    <img src="{{ $imgUrl }}" class="card-img-top" style="height:190px;object-fit:cover;" alt="{{ $dish->name }}">
                </a>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="badge bg-light text-dark border">{{ $dish->category?->name }}</span>
                        @if(! $dish->is_available)
                            <span class="badge bg-secondary">Hết món</span>
                        @endif
                    </div>
                    <h6 class="card-title mb-1">
                        <a href="{{ route('menu.show', $dish->slug) }}" class="text-dark text-decoration-none">{{ $dish->name }}</a>
                    </h6>
                    <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($dish->description, 75) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            @if($dish->sale_price && $dish->sale_price < $dish->price)
                                <span class="fw-bold text-danger">{{ number_format($dish->sale_price, 0, ',', '.') }}đ</span>
                                <small class="text-muted text-decoration-line-through ms-1">{{ number_format($dish->price, 0, ',', '.') }}đ</small>
                            @else
                                <span class="fw-bold text-danger">{{ number_format($dish->price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-hv btn-add-cart" data-dish-id="{{ $dish->id }}" @disabled(! $dish->is_available)>
                            <i class="bi bi-cart-plus"></i> Thêm
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center py-5">Không tìm thấy món ăn phù hợp.</div>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center ajax-pagination">
    {{ $dishes->links('pagination::bootstrap-5') }}
</div>