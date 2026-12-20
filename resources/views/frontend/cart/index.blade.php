@extends('layouts.frontend')
@section('title', 'Giỏ hàng - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Giỏ hàng của bạn</h2>

    @if(empty($summary['items']))
        <div class="alert alert-light border text-center py-5">
            <p class="mb-3">Giỏ hàng hiện đang trống.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-hv">Khám phá thực đơn</a>
        </div>
    @else
        <div class="table-responsive bg-white rounded shadow-sm p-3 mb-4">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Món ăn</th><th>Đơn giá</th><th style="width:140px;">Số lượng</th><th>Thành tiền</th><th class="text-end">Xóa</th></tr>
                </thead>
                <tbody>
                    @foreach($summary['items'] as $item)
                        <tr data-dish-id="{{ $item['dish_id'] }}">
                            <td class="fw-semibold">{{ $item['name'] }}</td>
                            <td>{{ number_format($item['price'], 0, ',', '.') }}đ</td>
                            <td>
                                <input type="number" class="form-control form-control-sm cart-qty-input" min="1" max="50" value="{{ $item['quantity'] }}">
                            </td>
                            <td class="row-subtotal fw-bold text-danger">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-cart"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center bg-white rounded shadow-sm p-4">
            <div>
                <span class="text-muted">Tạm tính:</span>
                <span id="cart-subtotal" class="fs-4 fw-bold text-danger ms-2">{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Tiếp tục chọn món</a>
                <a href="{{ route('checkout.create') }}" class="btn btn-hv">Tiến hành đặt món</a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $(document).on('change', '.cart-qty-input', function () {
        const row = $(this).closest('tr');
        const dishId = row.data('dish-id');
        const qty = parseInt($(this).val(), 10) || 1;

        $.ajax({
            url: "{{ route('cart.update') }}",
            method: 'PATCH',
            data: { dish_id: dishId, quantity: qty },
            success: function (res) {
                if (res.success) {
                    location.reload();
                }
            }
        });
    });

    $(document).on('click', '.btn-remove-cart', function () {
        const dishId = $(this).closest('tr').data('dish-id');
        $.ajax({
            url: "{{ route('cart.remove') }}",
            method: 'DELETE',
            data: { dish_id: dishId },
            success: function (res) {
                if (res.success) {
                    location.reload();
                }
            }
        });
    });
});
</script>
@endpush