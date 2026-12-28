@extends('layouts.app')

@section('title', 'Profil Mitra - foodLand')
@section('header_title', 'Profil Mitra & Warung')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
    <div class="flex flex-col items-center mb-6">
        <div class="w-20 h-20 rounded-full bg-[#2E7D32] text-white flex items-center justify-center text-3xl font-bold mb-3">
            {{ strtoupper(substr($user->store_name ?? 'W', 0, 1)) }}
        </div>
        <h3 class="font-bold text-lg text-gray-900">{{ $user->store_name }}</h3>
        <p class="text-xs text-gray-500">{{ $user->email }}</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik / Admin</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Warung / Resto</label>
            <input type="text" name="store_name" value="{{ old('store_name', $user->store_name) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Buka</label>
                <input type="time" name="open_time" value="{{ old('open_time', $user->open_time) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tutup (Mulai Diskon)</label>
                <input type="time" name="close_time" value="{{ old('close_time', $user->close_time) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap Warung</label>
            <textarea name="store_address" rows="3"
                      class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:ring-2 focus:ring-[#2E7D32]">{{ old('store_address', $user->store_address) }}</textarea>
        </div>

        <button type="submit" class="w-full bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold py-2.5 rounded-xl text-sm transition">
            Simpan Profil
        </button>
    </form>
</div>
@endsection