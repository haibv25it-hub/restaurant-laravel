@extends('layouts.admin')
@section('title', 'Chi tiết đơn ' . $order->order_code)
@section('page_title', 'Đơn hàng ' . $order->order_code)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Danh sách món</h5>
                    <a href="{{ route('admin.orders.pdf', $order) }}" class="btn btn-sm btn-danger">Tải hóa đơn PDF</a>
                </div>
                <table class="table mb-0">
                    <thead><tr><th>Món</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->dish_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                                <td>{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Lịch sử đổi trạng thái</h6>
                <ul class="list-group list-group-flush">
                    @foreach($order->statusHistories as $h)
                        <li class="list-group-item small">
                            <strong>{{ \App\Enums\OrderStatus::tryFrom($h->to_status)?->label() ?? $h->to_status }}</strong>
                            — {{ $h->note }}
                            <span class="text-muted">({{ $h->changedBy?->name ?? 'Hệ thống' }}, {{ $h->created_at }})</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Thông tin đơn</h6>
                <p class="small mb-1">Khách: <strong>{{ $order->customer_name }}</strong></p>
                <p class="small mb-1">SĐT: {{ $order->customer_phone }}</p>
                <p class="small mb-1">Hình thức: {{ $order->order_type->label() }}</p>
                @if($order->shipping_address)<p class="small mb-1">Địa chỉ: {{ $order->shipping_address }}</p>@endif
                <hr>
                <p class="small mb-1">Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }}đ</p>
                <p class="small mb-1">Giảm giá: -{{ number_format($order->discount_amount, 0, ',', '.') }}đ</p>
                <p class="small mb-1">Phí ship: {{ number_format($order->shipping_fee, 0, ',', '.') }}đ</p>
                <p class="fw-bold text-danger fs-5">Tổng: {{ number_format($order->total_amount, 0, ',', '.') }}đ</p>
            </div>
        </div>
    </div>
</div>
@endsection