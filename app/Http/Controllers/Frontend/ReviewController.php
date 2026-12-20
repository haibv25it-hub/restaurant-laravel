<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Dish $dish): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Vui lòng chọn số sao từ 1 đến 5.',
        ]);

        $completedOrder = Order::query()
            ->where('user_id', $request->user()->id)
            ->where('status', OrderStatus::Completed->value)
            ->whereHas('items', fn ($q) => $q->where('dish_id', $dish->id))
            ->latest()
            ->first();

        if (! $completedOrder) {
            return back()->with('error', 'Chỉ khách hàng đã mua và hoàn thành món này mới có thể đánh giá.');
        }

        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'dish_id' => $dish->id,
                'order_id' => $completedOrder->id,
            ],
            [
                'rating' => (int) $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'is_approved' => true,
            ]
        );

        return back()->with('success', 'Cảm ơn bạn đã đánh giá món ăn.');
    }
}