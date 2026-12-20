@extends('layouts.admin')
@section('title', $voucher->exists ? 'Sửa voucher' : 'Thêm voucher')
@section('page_title', $voucher->exists ? 'Sửa voucher' : 'Thêm voucher')
@section('content')
<div class="card border-0 shadow-sm col-lg-7"><div class="card-body">
    <form method="POST" action="{{ $voucher->exists ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}">
        @csrf @if($voucher->exists) @method('PUT') @endif
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Mã *</label><input type="text" name="code" value="{{ old('code', $voucher->code) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Loại *</label><select name="discount_type" class="form-select"><option value="percent" @selected($voucher->discount_type==='percent')>Phần trăm (%)</option><option value="fixed" @selected($voucher->discount_type==='fixed')>Số tiền (VNĐ)</option></select></div>
            <div class="col-md-6"><label class="form-label">Giá trị *</label><input type="number" name="discount_value" value="{{ old('discount_value', $voucher->discount_value) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Đơn tối thiểu</label><input type="number" name="min_order_amount" value="{{ old('min_order_amount', $voucher->min_order_amount ?? 0) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Giới hạn lượt dùng</label><input type="number" name="usage_limit" value="{{ old('usage_limit', $voucher->usage_limit) }}" class="form-control"></div>
        </div>
        <div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $voucher->exists ? $voucher->is_active : true))><label class="form-check-label">Kích hoạt</label></div>
        <button class="btn btn-danger">Lưu</button>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-light">Hủy</a>
    </form>
</div></div>
@endsection