@extends('layouts.admin')
@section('title', 'Cấu hình nhà hàng')
@section('page_title', 'Cấu hình nhà hàng')
@section('content')
<div class="card border-0 shadow-sm col-lg-8"><div class="card-body">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @foreach([
            'restaurant_name' => 'Tên nhà hàng',
            'restaurant_phone' => 'Số điện thoại',
            'restaurant_address' => 'Địa chỉ',
            'opening_hours' => 'Giờ mở cửa',
            'shipping_fee' => 'Phí giao hàng (VNĐ)',
            'cancel_reservation_hours' => 'Hủy đặt bàn trước (giờ)',
            'bank_name' => 'Ngân hàng QR',
            'bank_account' => 'Số tài khoản QR',
            'bank_holder' => 'Chủ tài khoản QR',
        ] as $key => $label)
            <div class="mb-3">
                <label class="form-label">{{ $label }}</label>
                <input type="text" name="{{ $key }}" value="{{ $settings[$key] ?? '' }}" class="form-control">
            </div>
        @endforeach
        <button class="btn btn-danger">Lưu cấu hình</button>
    </form>
</div></div>
@endsection