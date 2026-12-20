@extends('layouts.frontend')
@section('title', 'Thực đơn - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Thực đơn nhà hàng</h2>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form id="menu-filter-form" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tìm kiếm món ăn</label>
                    <input type="text" id="filter-q" name="q" class="form-control" placeholder="Nhập tên món (vd: Lẩu Thái, Gỏi cuốn)...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Danh mục</label>
                    <select id="filter-category" name="category_id" class="form-select">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Sắp xếp</label>
                    <select id="filter-sort" name="sort" class="form-select">
                        <option value="">Nổi bật</option>
                        <option value="bestseller">Bán chạy nhất</option>
                        <option value="price_asc">Giá tăng dần</option>
                        <option value="price_desc">Giá giảm dần</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" id="btn-reset-filter" class="btn btn-outline-secondary">Đặt lại</button>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Giá từ (VNĐ)</label>
                    <input type="number" id="filter-min" name="min_price" class="form-control" step="10000" min="0" placeholder="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Giá đến (VNĐ)</label>
                    <input type="number" id="filter-max" name="max_price" class="form-control" step="10000" min="0" placeholder="500000">
                </div>
            </form>
        </div>
    </div>

    <div id="menu-result-wrapper">
        @include('frontend.menu._dish_list', ['dishes' => $dishes])
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    let searchTimer = null;

    function fetchMenu(url = "{{ route('menu.ajax') }}") {
        const params = {
            q: $('#filter-q').val(),
            category_id: $('#filter-category').val(),
            sort: $('#filter-sort').val(),
            min_price: $('#filter-min').val(),
            max_price: $('#filter-max').val()
        };

        $.get(url, params, function (res) {
            if (res.success) {
                $('#menu-result-wrapper').html(res.data.html);
            }
        });
    }

    $('#filter-q').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => fetchMenu(), 250);
    });

    $('#filter-category, #filter-sort, #filter-min, #filter-max').on('change', function () {
        fetchMenu();
    });

    $('#btn-reset-filter').on('click', function () {
        $('#menu-filter-form')[0].reset();
        fetchMenu();
    });

    $(document).on('click', '.ajax-pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href) {
            fetchMenu(href);
        }
    });
})();
</script>
@endpush