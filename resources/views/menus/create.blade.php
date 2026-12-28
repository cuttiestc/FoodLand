@extends('layouts.app')

@section('title', 'Tambah Menu - foodLand')
@section('header_title', 'Tambah Menu Baru')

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

    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        <!-- Kolom Kiri: Form Utama -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm"
                       placeholder="Contoh: Nasi Goreng Spesial">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm bg-white">
                        <option value="Makanan Berat">Makanan Berat</option>
                        <option value="Roti & Kue">Roti & Kue</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Snack & Gorengan">Snack & Gorengan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Tersedia (Porsi)</label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Asli (Rp)</label>
                    <input type="number" name="original_price" value="{{ old('original_price') }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm"
                           placeholder="25000">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp)</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm"
                           placeholder="15000">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Menu</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] outline-none text-sm"
                          placeholder="Jelaskan isi porsi, kondisi makanan, atau catatan pengambilan...">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- Kolom Kanan: Upload Foto & Simpan -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Makanan</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E8F5E9] file:text-[#2E7D32] hover:file:bg-[#C8E6C9]">
                <p class="text-xs text-gray-400 mt-2">Format JPG, PNG, WebP. Maks 2MB.</p>
            </div>

            <button type="submit"
                    class="w-full bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold py-3 rounded-xl text-sm transition shadow-sm">
                Simpan Menu
            </button>
        </div>
    </form>
</div>
@endsection