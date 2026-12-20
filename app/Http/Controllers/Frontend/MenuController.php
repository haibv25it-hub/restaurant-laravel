<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $dishes = $this->buildQuery($request)->paginate(9)->withQueryString();

        return view('frontend.menu.index', compact('categories', 'dishes'));
    }

    public function filterAjax(Request $request): JsonResponse
    {
        $dishes = $this->buildQuery($request)->paginate(9)->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Tải thực đơn thành công.',
            'data' => [
                'html' => view('frontend.menu._dish_list', compact('dishes'))->render(),
                'total' => $dishes->total(),
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $dish = Dish::query()
            ->with(['category', 'images', 'reviews' => fn ($q) => $q->where('is_approved', true)->with('user')->latest()])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedDishes = Dish::query()
            ->with(['category', 'primaryImage'])
            ->where('category_id', $dish->category_id)
            ->where('id', '!=', $dish->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        $avgRating = round((float) $dish->reviews->avg('rating'), 1);

        return view('frontend.menu.show', compact('dish', 'relatedDishes', 'avgRating'));
    }

    private function buildQuery(Request $request)
    {
        $query = Dish::query()->with(['category', 'primaryImage']);

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($q = $request->string('q')->trim()->toString()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('min_price')) {
            $min = max(0, (int) $request->input('min_price'));
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$min]);
        }

        if ($request->filled('max_price')) {
            $max = max(0, (int) $request->input('max_price'));
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$max]);
        }

        return match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'bestseller' => $query->orderByDesc('sold_count'),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };
    }
}