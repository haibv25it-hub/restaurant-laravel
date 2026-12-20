@extends('layouts.frontend')
@section('title', 'Đặt bàn trực tuyến - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-2">Đặt bàn trực tuyến</h2>
    <p class="text-muted mb-4">Hỗ trợ hủy đặt bàn trước giờ hẹn tối thiểu {{ $cancelHours }} giờ. Có thể chọn món đặt trước.</p>

    <form method="POST" action="{{ route('reservations.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">1. Thời gian & Khu vực</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Ngày đặt *</label>
                            <input type="date" id="res-date" name="reservation_date" value="{{ old('reservation_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Giờ đặt *</label>
                            <input type="time" id="res-time" name="reservation_time" value="{{ old('reservation_time', '18:30') }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Số khách *</label>
                            <input type="number" id="res-guests" name="guests_count" value="{{ old('guests_count', 4) }}" min="1" max="30" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Khu vực</label>
                            <select id="res-area" name="area_preference" class="form-select">
                                <option value="all">Tất cả khu vực</option>
                                <option value="indoor">Trong nhà</option>
                                <option value="vip">Phòng VIP</option>
                                <option value="outdoor">Ngoài trời</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="button" id="btn-check-tables" class="btn btn-outline-danger w-100">
                                <i class="bi bi-search me-1"></i> Kiểm tra bàn trống (Ajax)
                            </button>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Chọn bàn trống (tùy chọn, nhân viên cũng có thể gán sau)</label>
                            <select id="res-table" name="table_id" class="form-select">
                                <option value="">-- Tự động đề xuất / Chờ nhân viên gán bàn --</option>
                            </select>
                            <div id="availability-msg" class="small mt-1 text-muted"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">2. Thông tin liên hệ</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ tên *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" name="note" value="{{ old('note') }}" class="form-control" placeholder="Sinh nhật, ghế trẻ em...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">3. Đặt món trước (tùy chọn)</h5>
                    <div style="max-height: 360px; overflow-y: auto;">
                        @foreach($dishes as $dish)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="me-2">
                                    <div class="small fw-semibold">{{ $dish->name }}</div>
                                    <div class="small text-danger">{{ number_format($dish->effective_price, 0, ',', '.') }}đ</div>
                                </div>
                                <input type="number" name="items[{{ $dish->id }}]" value="{{ old('items.' . $dish->id, 0) }}" min="0" max="50" class="form-control form-control-sm" style="width:72px;">
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn btn-hv w-100 mt-3 py-2 fw-semibold">Xác nhận đặt bàn</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    function loadAvailableTables() {
        const payload = {
            reservation_date: $('#res-date').val(),
            reservation_time: $('#res-time').val(),
            guests_count: $('#res-guests').val(),
            area_preference: $('#res-area').val()
        };

        $.post("{{ route('reservations.check') }}", payload, function (res) {
            const select = $('#res-table');
            select.find('option:not(:first)').remove();
            (res.data.tables || []).forEach(function (t) {
                select.append(`<option value="${t.id}">${t.code} - ${t.name} (${t.area.toUpperCase()}, ${t.capacity} chỗ)</option>`);
            });
            $('#availability-msg').removeClass('text-danger').addClass('text-success').text(res.message);
        }).fail(function (xhr) {
            $('#availability-msg').removeClass('text-success').addClass('text-danger')
                .text(xhr.responseJSON?.message || 'Không thể kiểm tra bàn trống.');
        });
    }

    $('#btn-check-tables').on('click', loadAvailableTables);
    loadAvailableTables();
});
</script>
@endpush