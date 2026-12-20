<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $featuredDishes = Dish::query()
            ->with(['category', 'primaryImage'])
            ->where('is_available', true)
            ->where('is_featured', true)
            ->take(8)
            ->get();
        $bestSellerDishes = Dish::query()
            ->with(['category', 'primaryImage'])
            ->where('is_available', true)
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();
        $reviews = Review::query()
            ->with(['user', 'dish'])
            ->where('is_approved', true)
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', compact('banners', 'categories', 'featuredDishes', 'bestSellerDishes', 'reviews'));
    }
}