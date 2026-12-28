@extends('layouts.app')

@section('title', 'Detail & Edit Menu - foodLand')
@section('header_title', 'Detail & Edit Menu')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('menus.index') }}" class="text-sm text-gray-500 hover:text-gray-800 mb-4 inline-block">← Kembali ke Kelola Menu</a>

    @if($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')

        <!-- Kolom Kiri -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $menu->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm bg-white">
                        @foreach(['Makanan Berat', 'Roti & Kue', 'Minuman', 'Snack & Gorengan'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $menu->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Tersedia (Porsi)</label>
                    <input type="number" name="stock" value="{{ old('stock', $menu->stock) }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Asli (Rp)</label>
                    <input type="number" name="original_price" value="{{ old('original_price', $menu->original_price) }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp)</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price', $menu->discount_price) }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Menu</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">{{ old('description', $menu->description) }}</textarea>
            </div>
        </div>

        <!-- Kolom Kanan: Preview Foto & Status -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-full h-40 object-cover rounded-xl mb-3">
                @else
                    <div class="w-full h-40 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-xs mb-3">Belum ada foto</div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E8F5E9] file:text-[#2E7D32] hover:file:bg-[#C8E6C9]">
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Tampilkan Menu</span>
                <input type="checkbox" name="is_active" value="1" {{ $menu->is_active ? 'checked' : '' }} class="w-5 h-5 accent-[#2E7D32]">
            </div>

            <button type="submit"
                    class="w-full bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection