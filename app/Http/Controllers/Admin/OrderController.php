<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): View
    {
        $query = Order::query()->with(['table', 'voucher']);

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }
        if ($code = $request->string('q')->trim()->toString()) {
            $query->where(function ($sub) use ($code) {
                $sub->where('order_code', 'like', "%{$code}%")
                    ->orWhere('customer_phone', 'like', "%{$code}%");
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'table', 'voucher', 'statusHistories.changedBy', 'payments']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $newStatus = OrderStatus::tryFrom($validated['status']);
        if (! $newStatus) {
            return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ.', 'data' => null], 422);
        }

        $updated = $this->orderService->updateStatus($order, $newStatus, $request->user(), $validated['note'] ?? null);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật trạng thái đơn sang: ' . $newStatus->label(),
            'data' => [
                'status' => $updated->status->value,
                'label' => $updated->status->label(),
                'badge_class' => $updated->status->badgeClass(),
                'payment_status_label' => $updated->payment_status->label(),
            ],
        ]);
    }

    public function exportPdf(Order $order): Response
    {
        $order->load(['items', 'table', 'voucher']);
        $pdf = Pdf::loadView('pdf.invoice', compact('order'))->setPaper('a4');

        return $pdf->download("hoa-don-{$order->order_code}.pdf");
    }
}