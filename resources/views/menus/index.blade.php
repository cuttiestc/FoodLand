@extends('layouts.app')

@section('title', 'Kelola Menu - foodLand')
@section('header_title', 'Kelola Menu Diskon')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="text-lg font-bold text-gray-800">Daftar Menu Warung</h3>
        <p class="text-sm text-gray-500">Atur harga diskon, stok porsi, dan status menu sebelum tutup.</p>
    </div>
    <a href="{{ route('menus.create') }}"
       class="bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-sm">
        + Tambah Menu
    </a>
</div>

@if($menus->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
        <p class="text-gray-500 text-sm">Belum ada menu diskon yang ditambahkan.</p>
        <a href="{{ route('menus.create') }}" class="inline-block mt-3 text-[#2E7D32] font-semibold text-sm hover:underline">
            Tambah menu pertama sekarang →
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($menus as $menu)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <!-- Foto Menu -->
                    <div class="h-44 bg-gray-100 relative overflow-hidden">
                        @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Belum ada foto</div>
                        @endif

                        <!-- Badge Diskon -->
                        <span class="absolute top-3 left-3 bg-[#2E7D32] text-white text-xs font-bold px-2.5 py-1 rounded-full">
                            -{{ $menu->discount_percent }}%
                        </span>

                        <!-- Badge Stok -->
                        <span class="absolute top-3 right-3 bg-white/90 text-gray-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                            Stok: {{ $menu->stock }}
                        </span>
                    </div>

                    <!-- Info Menu -->
                    <div class="p-4">
                        <p class="text-xs font-medium text-[#2E7D32]">{{ $menu->category }}</p>
                        <h4 class="font-bold text-gray-900 mt-0.5 truncate">{{ $menu->name }}</h4>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $menu->description }}</p>

                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-lg font-bold text-[#2E7D32]">Rp {{ number_format($menu->discount_price, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 line-through">Rp {{ number_format($menu->original_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="px-4 pb-4 pt-2 flex gap-2 border-t border-gray-50">
                    <a href="{{ route('menus.edit', $menu) }}"
                       class="flex-1 text-center bg-[#E8F5E9] hover:bg-[#C8E6C9] text-[#2E7D32] font-semibold py-2 rounded-xl text-xs transition">
                        Detail / Edit
                    </a>
                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection