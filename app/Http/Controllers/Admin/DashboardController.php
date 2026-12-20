<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayRevenue = (int) Order::query()
            ->where('status', OrderStatus::Completed->value)
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_amount');

        $weekRevenue = (int) Order::query()
            ->where('status', OrderStatus::Completed->value)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total_amount');

        $monthRevenue = (int) Order::query()
            ->where('status', OrderStatus::Completed->value)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        $newOrdersCount = Order::query()->where('status', OrderStatus::Pending->value)->count();
        $pendingReservationsCount = Reservation::query()->where('status', ReservationStatus::Pending->value)->count();

        $topDishes = Dish::query()
            ->with('category')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        $rows = Order::query()
            ->select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('status', OrderStatus::Completed->value)
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $chartLabels = [];
        $chartValues = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $chartLabels[] = now()->subDays($i)->format('d/m');
            $chartValues[] = (int) ($rows[$d] ?? 0);
        }

        return view('admin.dashboard', compact(
            'todayRevenue',
            'weekRevenue',
            'monthRevenue',
            'newOrdersCount',
            'pendingReservationsCount',
            'topDishes',
            'chartLabels',
            'chartValues'
        ));
    }
}