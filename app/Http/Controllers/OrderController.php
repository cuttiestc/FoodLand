<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('menu')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,ready_for_pickup,on_delivery,completed,cancelled',
            'courier_name' => 'nullable|string|max:100',
            'delivery_status' => 'nullable|string|max:150',
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function delivery()
    {
        $deliveries = Order::with('menu')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['ready_for_pickup', 'on_delivery', 'completed'])
            ->latest()
            ->get();

        return view('orders.delivery', compact('deliveries'));
    }
}