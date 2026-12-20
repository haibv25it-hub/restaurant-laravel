<?php

namespace App\Services;

use App\Models\Dish;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function getItems(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function getSummary(): array
    {
        $items = $this->getItems();
        $totalQty = 0;
        $subtotal = 0;

        foreach ($items as $item) {
            $totalQty += (int) $item['quantity'];
            $subtotal += (int) $item['price'] * (int) $item['quantity'];
        }

        return [
            'items' => array_values($items),
            'total_quantity' => $totalQty,
            'subtotal' => $subtotal,
        ];
    }

    public function add(int $dishId, int $quantity = 1): array
    {
        $dish = Dish::query()->with('primaryImage')->findOrFail($dishId);

        if (! $dish->is_available) {
            return ['ok' => false, 'message' => 'Món ăn hiện đã hết hàng.'];
        }

        $quantity = max(1, min(50, $quantity));
        $cart = $this->getItems();
        $price = $dish->effective_price;

        if (isset($cart[$dish->id])) {
            $cart[$dish->id]['quantity'] = min(50, $cart[$dish->id]['quantity'] + $quantity);
            $cart[$dish->id]['price'] = $price;
        } else {
            $cart[$dish->id] = [
                'dish_id' => $dish->id,
                'name' => $dish->name,
                'slug' => $dish->slug,
                'price' => $price,
                'quantity' => $quantity,
                'image' => $dish->primaryImage?->image_path ?? 'dishes/default-dish.jpg',
            ];
        }

        Session::put(self::SESSION_KEY, $cart);

        return ['ok' => true, 'message' => "Đã thêm \"{$dish->name}\" vào giỏ hàng."];
    }

    public function updateQuantity(int $dishId, int $quantity): array
    {
        $cart = $this->getItems();

        if (! isset($cart[$dishId])) {
            return ['ok' => false, 'message' => 'Món ăn không có trong giỏ hàng.'];
        }

        if ($quantity <= 0) {
            unset($cart[$dishId]);
        } else {
            $cart[$dishId]['quantity'] = min(50, $quantity);
        }

        Session::put(self::SESSION_KEY, $cart);

        return ['ok' => true, 'message' => 'Đã cập nhật giỏ hàng.'];
    }

    public function remove(int $dishId): array
    {
        $cart = $this->getItems();
        unset($cart[$dishId]);
        Session::put(self::SESSION_KEY, $cart);

        return ['ok' => true, 'message' => 'Đã xóa món khỏi giỏ hàng.'];
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
        Session::forget('applied_voucher');
    }
}