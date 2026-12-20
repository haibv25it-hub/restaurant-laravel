@extends('layouts.frontend')
@section('title', 'Đặt món - Nhà Hàng Hương Việt')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Thanh toán & Đặt món</h2>

    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Thông tin khách hàng</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ tên *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email nhận xác nhận</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Hình thức nhận món</h5>
                    <select name="order_type" id="order-type" class="form-select mb-3">
                        <option value="delivery" @selected(old('order_type') === 'delivery')>Giao tận nơi</option>
                        <option value="pickup" @selected(old('order_type') === 'pickup')>Mang về</option>
                        <option value="dine_in" @selected(old('order_type') === 'dine_in')>Ăn tại bàn</option>
                    </select>

                    <div id="box-delivery" class="mb-3">
                        <label class="form-label">Địa chỉ giao hàng *</label>
                        <input type="text" name="shipping_address" value="{{ old('shipping_address', auth()->user()?->address) }}" class="form-control">
                    </div>

                    <div id="box-dinein" class="mb-3 d-none">
                        <label class="form-label">Chọn bàn *</label>
                        <select name="table_id" class="form-select">
                            <option value="">-- Chọn bàn --</option>
                            @foreach($tables as $t)
                                <option value="{{ $t->id }}">{{ $t->code }} - {{ $t->name }} ({{ $t->capacity }} chỗ)</option>
                            @endforeach
                        </select>
                    </div>

                    <h5 class="fw-bold mb-2">Phương thức thanh toán</h5>
                    <select name="payment_method" id="payment-method" class="form-select">
                        <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                        <option value="bank_transfer">Chuyển khoản ngân hàng (QR)</option>
                    </select>

                    <div id="qr-box" class="alert alert-info mt-3 d-none">
                        <strong>Thông tin chuyển khoản:</strong><br>
                        Ngân hàng: {{ $bankInfo['bank_name'] }} | STK: <code>{{ $bankInfo['bank_account'] }}</code> | Chủ TK: {{ $bankInfo['bank_holder'] }}<br>
                        <img src="https://img.vietqr.io/image/MB-{{ $bankInfo['bank_account'] }}-compact2.png?amount={{ $summary['subtotal'] + $shippingFee }}&addInfo=HUONGVIET" alt="QR chuyển khoản" class="mt-2 rounded" style="max-width:220px;">
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea name="note" rows="2" class="form-control">{{ old('note') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Tóm tắt đơn hàng</h5>
                    @foreach($summary['items'] as $item)
                        <div class="d-flex justify-content-between small mb-2">
                            <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
                            <span>{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="input-group mb-2">
                        <input type="text" name="voucher_code" id="voucher-code" value="{{ old('voucher_code', session('applied_voucher')) }}" class="form-control" placeholder="Mã voucher (vd: HUONGVIET10)">
                        <button type="button" id="btn-apply-voucher" class="btn btn-outline-danger">Áp dụng</button>
                    </div>
                    <div id="voucher-msg" class="small mb-2"></div>

                    <div class="d-flex justify-content-between small"><span>Tạm tính</span><span>{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</span></div>
                    <div class="d-flex justify-content-between small"><span>Giảm giá</span><span id="summary-discount">0đ</span></div>
                    <div class="d-flex justify-content-between small"><span>Phí giao hàng</span><span id="summary-shipping">{{ number_format($shippingFee, 0, ',', '.') }}đ</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 text-danger mb-3">
                        <span>Tổng cộng</span>
                        <span id="summary-total">{{ number_format($summary['subtotal'] + $shippingFee, 0, ',', '.') }}đ</span>
                    </div>
                    <button type="submit" class="btn btn-hv w-100 py-2 fw-semibold">Xác nhận đặt món</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    function toggleOrderType() {
        const type = $('#order-type').val();
        $('#box-delivery').toggleClass('d-none', type !== 'delivery');
        $('#box-dinein').toggleClass('d-none', type !== 'dine_in');
        if (type !== 'delivery') {
            $('#summary-shipping').text('0đ');
        }
    }
    $('#order-type').on('change', toggleOrderType);
    toggleOrderType();

    $('#payment-method').on('change', function () {
        $('#qr-box').toggleClass('d-none', $(this).val() !== 'bank_transfer');
    });

    $('#btn-apply-voucher').on('click', function () {
        const code = $('#voucher-code').val();
        $.post("{{ route('voucher.apply') }}", { code: code }, function (res) {
            $('#voucher-msg').removeClass('text-danger').addClass('text-success').text(res.message);
            $('#summary-discount').text('-' + Number(res.data.discount).toLocaleString('vi-VN') + 'đ');
            $('#summary-total').text(Number(res.data.total).toLocaleString('vi-VN') + 'đ');
        }).fail(function (xhr) {
            const msg = xhr.responseJSON?.message || 'Mã không hợp lệ.';
            $('#voucher-msg').removeClass('text-success').addClass('text-danger').text(msg);
        });
    });
});
</script>
@endpush