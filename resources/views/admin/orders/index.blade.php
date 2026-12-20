@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng')
@section('page_title', 'Quản lý đơn hàng')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:260px;" placeholder="Mã đơn / SĐT...">
    <select name="status" class="form-select" style="max-width:200px;">
        <option value="">Tất cả trạng thái</option>
        @foreach(\App\Enums\OrderStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <button class="btn btn-secondary">Lọc</button>
</form>

<div class="card border-0 shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Mã đơn</th><th>Khách hàng</th><th>Hình thức</th><th>Tổng tiền</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr data-order-id="{{ $order->id }}">
                    <td><strong>{{ $order->order_code }}</strong></td>
                    <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_phone }}</small></td>
                    <td>{{ $order->order_type->label() }}</td>
                    <td class="fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                    <td>
                        <select class="form-select form-select-sm order-status-select" style="width:165px;">
                            @foreach(\App\Enums\OrderStatus::cases() as $st)
                                <option value="{{ $st->value }}" @selected($order->status === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                        <a href="{{ route('admin.orders.pdf', $order) }}" class="btn btn-sm btn-outline-dark">PDF</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection

@push('scripts')
<script>
$(document).on('change', '.order-status-select', function () {
    const orderId = $(this).closest('tr').data('order-id');
    const status = $(this).val();

    $.ajax({
        url: `/admin/orders/${orderId}/status`,
        method: 'PATCH',
        data: { status: status },
        success: function (res) {
            Swal.fire({ icon: 'success', title: res.message, timer: 1200, showConfirmButton: false });
        },
        error: function (xhr) {
            Swal.fire({ icon: 'error', title: xhr.responseJSON?.message || 'Lỗi cập nhật' });
        }
    });
});
</script>
@endpush