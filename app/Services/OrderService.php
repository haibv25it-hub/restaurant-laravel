<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly VoucherService $voucherService
    ) {}

    public function createOrder(array $data, ?User $user): Order
    {
        $cartItems = $this->cartService->getItems();
        if (empty($cartItems)) {
            throw new \RuntimeException('Giỏ hàng đang trống.');
        }

        $order = DB::transaction(function () use ($data, $user, $cartItems) {
            $subtotal = 0;
            $resolvedItems = [];

            foreach ($cartItems as $item) {
                $dish = Dish::query()->lockForUpdate()->find($item['dish_id']);
                if (! $dish || ! $dish->is_available) {
                    throw new \RuntimeException('Món "' . ($item['name'] ?? '') . '" hiện không còn phục vụ.');
                }

                $qty = max(1, (int) $item['quantity']);
                $unitPrice = $dish->effective_price;
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $resolvedItems[] = [
                    'dish' => $dish,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineTotal,
                ];
            }

            $orderType = OrderType::from($data['order_type']);
            $shippingFee = $orderType === OrderType::Delivery
                ? (int) Setting::getValue('shipping_fee', '20000')
                : 0;

            $discountAmount = 0;
            $voucherId = null;

            if (! empty($data['voucher_code'])) {
                $voucher = Voucher::query()
                    ->where('code', strtoupper(trim($data['voucher_code'])))
                    ->lockForUpdate()
                    ->first();

                $eval = $this->voucherService->evaluate($data['voucher_code'], $subtotal, $voucher);
                if (! $eval['valid'] || ! $eval['voucher']) {
                    throw new \RuntimeException($eval['message']);
                }

                $discountAmount = $eval['discount'];
                $voucherId = $eval['voucher']->id;
                $eval['voucher']->increment('used_count');
            }

            $totalAmount = max(0, $subtotal - $discountAmount + $shippingFee);
            $paymentMethod = PaymentMethod::from($data['payment_method']);

            $order = Order::create([
                'order_code' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'user_id' => $user?->id,
                'table_id' => $orderType === OrderType::DineIn ? ($data['table_id'] ?? null) : null,
                'voucher_id' => $voucherId,
                'order_type' => $orderType->value,
                'payment_method' => $paymentMethod->value,
                'payment_status' => PaymentStatus::Unpaid->value,
                'status' => OrderStatus::Pending->value,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? $user?->email,
                'shipping_address' => $orderType === OrderType::Delivery ? ($data['shipping_address'] ?? null) : null,
                'note' => $data['note'] ?? null,
            ]);

            foreach ($resolvedItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $row['dish']->id,
                    'dish_name' => $row['dish']->name,
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
                $row['dish']->increment('sold_count', $row['quantity']);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $user?->id,
                'from_status' => null,
                'to_status' => OrderStatus::Pending->value,
                'note' => 'Khách hàng đặt món trực tuyến.',
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod->value,
                'amount' => $totalAmount,
                'status' => 'pending',
                'transaction_ref' => 'TXN-' . strtoupper(Str::random(8)),
            ]);

            return $order;
        });

        $this->cartService->clear();

        if (! empty($order->customer_email)) {
            try {
                Mail::raw(
                    "Xin chào {$order->customer_name},\nĐơn hàng {$order->order_code} tổng tiền " .
                    number_format($order->total_amount, 0, ',', '.') . "đ đã được tiếp nhận.",
                    fn ($m) => $m->to($order->customer_email)->subject("Xác nhận đơn hàng {$order->order_code}")
                );
            } catch (\Throwable $e) {
                Log::warning('Không gửi được email xác nhận đơn: ' . $e->getMessage());
            }
        }

        return $order;
    }

    public function updateStatus(Order $order, OrderStatus $newStatus, ?User $actor, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $actor, $note) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $oldStatus = $locked->status;

            if ($oldStatus === $newStatus) {
                return $locked;
            }

            $locked->status = $newStatus;
            if ($newStatus === OrderStatus::Completed) {
                $locked->payment_status = PaymentStatus::Paid;
                $locked->payments()->latest()->first()?->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }
            $locked->save();

            OrderStatusHistory::create([
                'order_id' => $locked->id,
                'changed_by' => $actor?->id,
                'from_status' => $oldStatus->value,
                'to_status' => $newStatus->value,
                'note' => $note ?: 'Cập nhật trạng thái đơn hàng.',
            ]);

            return $locked;
        });
    }
}