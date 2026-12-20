<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index(): View
    {
        $summary = $this->cartService->getSummary();

        return view('frontend.cart.index', compact('summary'));
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dish_id' => ['required', 'integer', 'exists:dishes,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $res = $this->cartService->add((int) $validated['dish_id'], (int) ($validated['quantity'] ?? 1));

        return response()->json([
            'success' => $res['ok'],
            'message' => $res['message'],
            'data' => $this->cartService->getSummary(),
        ], $res['ok'] ? 200 : 422);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dish_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $res = $this->cartService->updateQuantity((int) $validated['dish_id'], (int) $validated['quantity']);

        return response()->json([
            'success' => $res['ok'],
            'message' => $res['message'],
            'data' => $this->cartService->getSummary(),
        ], $res['ok'] ? 200 : 404);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate(['dish_id' => ['required', 'integer']]);
        $res = $this->cartService->remove((int) $validated['dish_id']);

        return response()->json([
            'success' => $res['ok'],
            'message' => $res['message'],
            'data' => $this->cartService->getSummary(),
        ]);
    }
}