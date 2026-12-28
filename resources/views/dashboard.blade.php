@extends('layouts.app')

@section('title', 'Dashboard - foodLand')
@section('header_title', 'Dashboard Ringkasan')

@section('content')
<!-- 4 Kartu Statistik -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Total Menu Diskon</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalMenus }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Total Pesanan</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Pesanan Aktif</p>
        <p class="text-2xl font-bold text-[#2E7D32] mt-1">{{ $activeOrders }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Pendapatan Selesai</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
    </div>
</div>

<!-- Grid Bawah: Pesanan Terbaru + Widget Hijau QR -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Pesanan Terbaru</h3>
        @if($recentOrders->isEmpty())
            <p class="text-sm text-gray-500">Belum ada pesanan masuk.</p>
        @else
            <div class="space-y-3">
                @foreach($recentOrders as $order)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <div>
                            <p class="font-semibold text-sm text-gray-800">{{ $order->customer_name }} — {{ $order->menu->name ?? 'Menu' }}</p>
                            <p class="text-xs text-gray-500">Kode: {{ $order->order_code }} • {{ $order->quantity }} porsi</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#E8F5E9] text-[#2E7D32]">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Widget Hijau Cepat sesuai Figma -->
    <div class="bg-[#2E7D32] text-white rounded-2xl p-6 flex flex-col justify-between shadow-sm">
        <div>
            <h3 class="font-bold text-lg">Akses Cepat QR</h3>
            <p class="text-sm text-green-100 mt-1">Scan atau verifikasi kode pesanan customer saat pickup di warung.</p>
        </div>
        <a href="{{ route('orders.index') }}" class="mt-6 block text-center bg-white text-[#2E7D32] font-semibold py-2.5 rounded-xl text-sm hover:bg-green-50 transition">
            Buka Pesanan & QR
        </a>
    </div>
</div>
@endsection