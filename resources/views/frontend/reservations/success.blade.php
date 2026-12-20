@extends('layouts.frontend')
@section('title', 'Đặt bàn thành công')

@section('content')
<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:640px;">
        <div class="card-body p-4">
            <i class="bi bi-calendar-check-fill text-success display-4"></i>
            <h3 class="fw-bold mt-2">Đặt bàn thành công!</h3>
            <p class="text-muted">Mã đặt bàn: <strong>{{ $reservation->code }}</strong> | Trạng thái: <span class="badge bg-warning text-dark">{{ $reservation->status->label() }}</span></p>
            <p class="small">
                Ngày: <strong>{{ $reservation->reservation_date->format('d/m/Y') }}</strong> —
                Giờ: <strong>{{ substr((string) $reservation->reservation_time, 0, 5) }}</strong> —
                Số khách: <strong>{{ $reservation->guests_count }}</strong>
                @if($reservation->table)
                    | Bàn: <strong>{{ $reservation->table->code }}</strong>
                @endif
            </p>
            @if($reservation->items->isNotEmpty())
                <div class="text-start border-top pt-3 mt-3">
                    <h6 class="fw-bold">Món đặt trước:</h6>
                    <ul class="list-unstyled small mb-0">
                        @foreach($reservation->items as $item)
                            <li>• {{ $item->dish?->name }} x{{ $item->quantity }} ({{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}đ)</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <a href="{{ route('home') }}" class="btn btn-hv mt-4">Về trang chủ</a>
        </div>
    </div>
</div>
@endsection