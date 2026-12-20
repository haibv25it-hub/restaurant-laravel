<?php

namespace App\Services;

use App\Models\Voucher;

class VoucherService
{
    public function evaluate(string $code, int $subtotal, ?Voucher $lockedVoucher = null): array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === '') {
            return ['valid' => false, 'message' => 'Vui lòng nhập mã voucher.', 'discount' => 0, 'voucher' => null];
        }

        $voucher = $lockedVoucher ?? Voucher::query()->where('code', $normalized)->first();

        if (! $voucher || ! $voucher->is_active) {
            return ['valid' => false, 'message' => 'Mã voucher không tồn tại hoặc đã ngừng hoạt động.', 'discount' => 0, 'voucher' => null];
        }

        $now = now();
        if ($voucher->starts_at && $now->lt($voucher->starts_at)) {
            return ['valid' => false, 'message' => 'Mã voucher chưa đến thời gian áp dụng.', 'discount' => 0, 'voucher' => null];
        }
        if ($voucher->expires_at && $now->gt($voucher->expires_at)) {
            return ['valid' => false, 'message' => 'Mã voucher đã hết hạn.', 'discount' => 0, 'voucher' => null];
        }
        if ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) {
            return ['valid' => false, 'message' => 'Mã voucher đã hết lượt sử dụng.', 'discount' => 0, 'voucher' => null];
        }
        if ($subtotal < $voucher->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format($voucher->min_order_amount, 0, ',', '.') . 'đ để áp dụng mã này.',
                'discount' => 0,
                'voucher' => null,
            ];
        }

        $discount = $voucher->discount_type === 'percent'
            ? (int) floor($subtotal * $voucher->discount_value / 100)
            : (int) min($subtotal, $voucher->discount_value);

        return [
            'valid' => true,
            'message' => 'Áp dụng mã ' . $voucher->code . ' thành công.',
            'discount' => max(0, $discount),
            'voucher' => $voucher,
        ];
    }
}