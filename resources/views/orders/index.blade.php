@extends('layouts.app')

@section('title', 'Pesanan & QR - foodLand')
@section('header_title', 'Pesanan & Verifikasi QR')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Daftar Pesanan -->
    <div class="lg:col-span-2 space-y-4">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col md:flex-row justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-bold text-gray-900">{{ $order->order_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#2E7D32]">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>
                    <p class="text-sm font-medium text-gray-800">{{ $order->customer_name }} — {{ $order->menu->name ?? 'Menu' }} ({{ $order->quantity }}x)</p>
                    <p class="text-xs text-gray-500 mt-0.5">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <!-- Form Ubah Status Cepat -->
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white outline-none focus:ring-2 focus:ring-[#2E7D32]">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="ready_for_pickup" {{ $order->status == 'ready_for_pickup' ? 'selected' : '' }}>Siap Diambil</option>
                        <option value="on_delivery" {{ $order->status == 'on_delivery' ? 'selected' : '' }}>Sedang Diantar</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="bg-[#2E7D32] hover:bg-[#1B5E20] text-white px-3 py-2 rounded-xl text-xs font-semibold transition">
                        Update
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">
                Belum ada pesanan masuk.
            </div>
        @endforelse
    </div>

    <!-- Panel QR Hijau (sesuai Figma) -->
    <div class="bg-[#2E7D32] text-white rounded-2xl p-6 shadow-sm h-fit text-center">
        <h3 class="font-bold text-lg">QR Verifikasi Pickup</h3>
        <p class="text-xs text-green-100 mt-1 mb-5">Tunjukkan atau scan kode QR saat customer/kurir mengambil pesanan.</p>

        @if($orders->isNotEmpty())
            @php $latest = $orders->first(); @endphp
            <div class="bg-white p-4 rounded-2xl inline-block shadow-inner">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($latest->order_code) }}" alt="QR Code" class="w-40 h-40">
            </div>
            <p class="mt-4 font-bold tracking-wider">{{ $latest->order_code }}</p>
            <p class="text-xs text-green-100">{{ $latest->customer_name }}</p>
        @else
            <div class="bg-white/10 rounded-xl p-8 text-xs text-green-100">
                QR akan muncul saat ada pesanan.
            </div>
        @endif
    </div>
</div>
@endsection