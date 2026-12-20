@extends('layouts.frontend')
@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:640px;">
        <div class="card-body p-4">
            <i class="bi bi-check-circle-fill text-success display-4"></i>
            <h3 class="fw-bold mt-2">Đặt món thành công!</h3>
            <p class="text-muted">Mã đơn hàng: <strong>{{ $order->order_code }}</strong> | Trạng thái: <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></p>
            <p class="fs-5 fw-bold text-danger">Tổng thanh toán: {{ number_format($order->total_amount, 0, ',', '.') }}đ</p>
            @if($order->payment_method->value === 'bank_transfer')
                <div class="alert alert-info text-start">
                    Vui lòng chuyển khoản <strong>{{ number_format($order->total_amount, 0, ',', '.') }}đ</strong> tới
                    <strong>{{ $bankInfo['bank_name'] }} - {{ $bankInfo['bank_account'] }}</strong> ({{ $bankInfo['bank_holder'] }})
                    với nội dung <code>{{ $order->order_code }}</code>.
                </div>
            @endif
            <a href="{{ route('menu.index') }}" class="btn btn-hv mt-2">Tiếp tục xem thực đơn</a>
        </div>
    </div>
</div>
@endsection