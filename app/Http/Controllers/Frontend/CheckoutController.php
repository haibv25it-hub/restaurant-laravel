<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Table;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly VoucherService $voucherService,
        private readonly OrderService $orderService
    ) {}

    public function create(): View|RedirectResponse
    {
        $summary = $this->cartService->getSummary();
        if (empty($summary['items'])) {
            return redirect()->route('menu.index')->with('error', 'Giỏ hàng trống, hãy chọn món trước.');
        }

        $tables = Table::query()->orderBy('code')->get();
        $shippingFee = (int) Setting::getValue('shipping_fee', '20000');
        $bankInfo = [
            'bank_name' => Setting::getValue('bank_name', 'MB Bank'),
            'bank_account' => Setting::getValue('bank_account', '0905123456'),
            'bank_holder' => Setting::getValue('bank_holder', 'NHA HANG HUONG VIET'),
        ];

        return view('frontend.checkout.create', compact('summary', 'tables', 'shippingFee', 'bankInfo'));
    }

    public function applyVoucher(Request $request): JsonResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:30']]);
        $summary = $this->cartService->getSummary();
        $shippingFee = (int) Setting::getValue('shipping_fee', '20000');
        $eval = $this->voucherService->evaluate($request->string('code')->toString(), $summary['subtotal']);

        if (! $eval['valid']) {
            return response()->json([
                'success' => false,
                'message' => $eval['message'],
                'data' => null,
            ], 422);
        }

        session(['applied_voucher' => $eval['voucher']->code]);
        $total = max(0, $summary['subtotal'] - $eval['discount'] + $shippingFee);

        return response()->json([
            'success' => true,
            'message' => $eval['message'],
            'data' => [
                'code' => $eval['voucher']->code,
                'discount' => $eval['discount'],
                'shipping_fee' => $shippingFee,
                'total' => $total,
            ],
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->orderService->createOrder($request->validated(), $request->user());

            return redirect()->route('checkout.success', $order->order_code)
                ->with('success', "Đặt hàng thành công! Mã đơn: {$order->order_code}");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $orderCode): View
    {
        $order = Order::query()->with(['items', 'table', 'voucher'])->where('order_code', $orderCode)->firstOrFail();
        $bankInfo = [
            'bank_name' => Setting::getValue('bank_name', 'MB Bank'),
            'bank_account' => Setting::getValue('bank_account', '0905123456'),
            'bank_holder' => Setting::getValue('bank_holder', 'NHA HANG HUONG VIET'),
        ];

        return view('frontend.checkout.success', compact('order', 'bankInfo'));
    }
}