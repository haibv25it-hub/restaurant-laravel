@extends('layouts.frontend')
@section('title', 'Đơn hàng của tôi')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Lịch sử đơn hàng</h2>
    @forelse($orders as $order)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                    <div><strong>{{ $order->order_code }}</strong> — {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                </div>
                <div class="small text-muted mb-2">Tổng tiền: <strong class="text-danger">{{ number_format($order->total_amount, 0, ',', '.') }}đ</strong></div>
                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between align-items-center small py-1 border-top">
                        <span>{{ $item->dish_name }} x{{ $item->quantity }}</span>
                        @if($order->status->value === 'completed' && $item->dish)
                            <form method="POST" action="{{ route('reviews.store', $item->dish) }}" class="d-flex gap-1 align-items-center">
                                @csrf
                                <select name="rating" class="form-select form-select-sm" style="width:72px;">
                                    @for($s = 5; $s >= 1; $s--)<option value="{{ $s }}">{{ $s }}★</option>@endfor
                                </select>
                                <input type="text" name="comment" class="form-control form-control-sm" placeholder="Nhận xét..." style="width:170px;">
                                <button class="btn btn-sm btn-outline-danger">Đánh giá</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="alert alert-light border">Bạn chưa có đơn hàng nào.</div>
    @endforelse
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection