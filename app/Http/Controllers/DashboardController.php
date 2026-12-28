<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $totalMenus = Menu::where('user_id', $userId)->count();
        $totalOrders = Order::where('user_id', $userId)->count();
        $activeOrders = Order::where('user_id', $userId)->whereIn('status', ['pending', 'ready_for_pickup', 'on_delivery'])->count();
        $revenue = Order::where('user_id', $userId)->where('status', 'completed')->sum('total_price');
        $recentOrders = Order::with('menu')->where('user_id', $userId)->latest()->take(5)->get();

        return view('dashboard', compact('totalMenus', 'totalOrders', 'activeOrders', 'revenue', 'recentOrders'));
    }
}