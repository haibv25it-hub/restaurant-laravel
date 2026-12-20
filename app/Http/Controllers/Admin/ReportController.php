<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $byDay = Order::query()
            ->select(DB::raw('DATE(created_at) as period'), DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(total_amount) as revenue'))
            ->where('status', OrderStatus::Completed->value)
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $byDish = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->select('order_items.dish_name', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->where('orders.status', OrderStatus::Completed->value)
            ->whereBetween('orders.created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->groupBy('order_items.dish_name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $byCategory = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('dishes', 'dishes.id', '=', 'order_items.dish_id')
            ->leftJoin('categories', 'categories.id', '=', 'dishes.category_id')
            ->select(DB::raw('COALESCE(categories.name, "Khác") as category_name'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->where('orders.status', OrderStatus::Completed->value)
            ->whereBetween('orders.created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->groupBy('category_name')
            ->orderByDesc('revenue')
            ->get();

        return view('admin.reports.index', compact('from', 'to', 'byDay', 'byDish', 'byCategory'));
    }
}