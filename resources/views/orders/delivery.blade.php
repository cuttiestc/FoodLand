@extends('layouts.app')

@section('title', 'Live Delivery - foodLand')
@section('header_title', 'Live Delivery & Tracking Kurir')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Area Peta Rute (Visual Simulasi) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-3">Peta Rute Pengantaran</h3>
        <div class="w-full h-80 rounded-xl bg-[#E8F5E9] border border-green-100 relative overflow-hidden flex items-center justify-center">
            <div class="text-center">
                <div class="text-4xl mb-2">🗺️</div>
                <p class="text-sm font-semibold text-[#2E7D32]">Tracking Aktif</p>
                <p class="text-xs text-gray-600 mt-1">Titik Resto → Kurir → Alamat Customer</p>
            </div>
        </div>
    </div>

    <!-- Status Kurir -->
    <div class="space-y-4">
        <h3 class="font-bold text-gray-800">Update Status Kurir</h3>
        @forelse($deliveries as $item)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-sm text-gray-900">{{ $item->order_code }}</p>
                        <p class="text-xs text-gray-500">{{ $item->customer_name }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#FFF8F0] text-orange-700 border border-orange-200">
                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                    </span>
                </div>

                <form action="{{ route('orders.updateStatus', $item) }}" method="POST" class="space-y-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $item->status }}">
                    <input type="text" name="courier_name" value="{{ $item->courier_name }}" placeholder="Nama Kurir"
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs outline-none focus:ring-2 focus:ring-[#2E7D32]">
                    <select name="delivery_status" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-xs bg-white outline-none focus:ring-2 focus:ring-[#2E7D32]">
                        <option value="Kurir menuju resto" {{ $item->delivery_status == 'Kurir menuju resto' ? 'selected' : '' }}>Kurir menuju resto</option>
                        <option value="Pesanan diambil kurir" {{ $item->delivery_status == 'Pesanan diambil kurir' ? 'selected' : '' }}>Pesanan diambil kurir</option>
                        <option value="Sedang diantar ke lokasi" {{ $item->delivery_status == 'Sedang diantar ke lokasi' ? 'selected' : '' }}>Sedang diantar ke lokasi</option>
                        <option value="Tiba di tujuan" {{ $item->delivery_status == 'Tiba di tujuan' ? 'selected' : '' }}>Tiba di tujuan</option>
                    </select>
                    <button type="submit" class="w-full bg-[#2E7D32] hover:bg-[#1B5E20] text-white py-2 rounded-xl text-xs font-semibold transition">
                        Simpan Status Kurir
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-6 text-center text-xs text-gray-500">
                Belum ada pengiriman aktif.
            </div>
        @endforelse
    </div>
</div>
@endsection