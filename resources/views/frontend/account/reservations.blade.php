@extends('layouts.frontend')
@section('title', 'Lịch sử đặt bàn')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Lịch sử đặt bàn</h2>
    <div class="card border-0 shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Mã</th><th>Ngày / Giờ</th><th>Số khách</th><th>Bàn</th><th>Trạng thái</th><th class="text-end">Hủy</th></tr></thead>
            <tbody>
                @foreach($reservations as $r)
                    <tr>
                        <td><strong>{{ $r->code }}</strong></td>
                        <td>{{ $r->reservation_date->format('d/m/Y') }} {{ substr((string) $r->reservation_time, 0, 5) }}</td>
                        <td>{{ $r->guests_count }}</td>
                        <td>{{ $r->table?->code ?? 'Chờ gán' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $r->status->label() }}</span></td>
                        <td class="text-end">
                            @if(in_array($r->status->value, ['pending', 'confirmed'], true))
                                <form method="POST" action="{{ route('account.reservations.cancel', $r) }}" class="d-inline">@csrf
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hủy đặt bàn này?')">Hủy</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $reservations->links('pagination::bootstrap-5') }}</div>
</div>
@endsection