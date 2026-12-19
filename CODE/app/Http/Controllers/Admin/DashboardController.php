<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::revenue()->sum('total');
        $totalOrders = Order::count();
        $pendingOrders = Order::status(OrderStatus::Pending->value)->count();
        $totalProducts = Product::count();

        $recentOrders = Order::latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
