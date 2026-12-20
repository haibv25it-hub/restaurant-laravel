@extends('layouts.admin')
@section('title', 'Quản lý đặt bàn')
@section('page_title', 'Quản lý đặt bàn & Sơ đồ bàn')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h6 class="fw-bold mb-0">Sơ đồ bàn ngày {{ \Carbon\Carbon::parse($mapDate)->format('d/m/Y') }}</h6>
            <div class="small">
                <span class="badge bg-success">Trống</span>
                <span class="badge bg-warning text-dark">Có lịch đặt</span>
                <span class="badge bg-secondary">Bảo trì</span>
            </div>
        </div>
        <div class="row g-2">
            @foreach($tables as $t)
                @php
                    $isBusy = $busyTableIds->has($t->id);
                    $boxClass = $t->status->value === 'maintenance'
                        ? 'bg-secondary text-white'
                        : ($isBusy ? 'bg-warning text-dark' : 'bg-success-subtle border border-success text-dark');
                @endphp
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="p-2 rounded text-center {{ $boxClass }}">
                        <div class="fw-bold">{{ $t->code }}</div>
                        <div class="small">{{ strtoupper($t->area) }} • {{ $t->capacity }}p</div>
                        <div class="small">{{ $t->status->value === 'maintenance' ? 'Bảo trì' : ($isBusy ? 'Có lịch' : 'Trống') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="date" name="date" value="{{ request('date', $mapDate) }}" class="form-control" style="max-width:180px;">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:240px;" placeholder="Mã / Tên / SĐT...">
    <select name="status" class="form-select" style="max-width:180px;">
        <option value="">Tất cả trạng thái</option>
        @foreach(\App\Enums\ReservationStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    <button class="btn btn-secondary">Lọc</button>
</form>

<div class="card border-0 shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Mã</th><th>Khách</th><th>Ngày / Giờ</th><th>Khách</th><th>Gán bàn</th><th>Trạng thái</th></tr>
        </thead>
        <tbody>
            @foreach($reservations as $r)
                <tr data-id="{{ $r->id }}">
                    <td><strong>{{ $r->code }}</strong></td>
                    <td>{{ $r->customer_name }}<br><small class="text-muted">{{ $r->customer_phone }}</small></td>
                    <td>{{ $r->reservation_date->format('d/m/Y') }} {{ substr((string) $r->reservation_time, 0, 5) }}</td>
                    <td>{{ $r->guests_count }}</td>
                    <td>
                        <select class="form-select form-select-sm res-table-select" style="width:140px;">
                            <option value="">-- Chưa gán --</option>
                            @foreach($tables as $t)
                                <option value="{{ $t->id }}" @selected($r->table_id === $t->id)>{{ $t->code }} ({{ $t->capacity }}p)</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-select form-select-sm res-status-select" style="width:155px;">
                            @foreach(\App\Enums\ReservationStatus::cases() as $st)
                                <option value="{{ $st->value }}" @selected($r->status === $st)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $reservations->links('pagination::bootstrap-5') }}</div>
@endsection

@push('scripts')
<script>
$(document).on('change', '.res-status-select, .res-table-select', function () {
    const row = $(this).closest('tr');
    const id = row.data('id');
    const status = row.find('.res-status-select').val();
    const tableId = row.find('.res-table-select').val();

    $.ajax({
        url: `/admin/reservations/${id}/status`,
        method: 'PATCH',
        data: { status: status, table_id: tableId || null },
        success: function (res) {
            Swal.fire({ icon: 'success', title: res.message, timer: 1200, showConfirmButton: false });
        },
        error: function (xhr) {
            Swal.fire({ icon: 'error', title: xhr.responseJSON?.message || 'Trùng lịch bàn!' });
        }
    });
});
</script>
@endpush