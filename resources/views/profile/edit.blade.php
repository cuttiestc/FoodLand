@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Profil Mitra</h1>
        <p class="text-sm text-gray-500">Kelola informasi toko, foto, dan jam operasional.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-5 pb-4 border-b border-gray-100">
                <div class="w-20 h-20 rounded-2xl bg-gray-100 border border-gray-200 overflow-hidden flex items-center justify-center shrink-0">
                    @if($user->store_logo)
                        <img src="{{ asset('storage/' . $user->store_logo) }}" alt="Logo Toko" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs text-gray-400">No Foto</span>
                    @endif
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto / Logo Toko</label>
                    <input type="file" name="store_logo" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#2E7D32] file:text-white hover:file:bg-[#1B5E20]">
                    <p class="text-xs text-gray-400 mt-1">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Toko</label>
                    <input type="text" name="store_name" value="{{ old('store_name', $user->store_name) }}" required
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full rounded-xl border-gray-200 bg-gray-50 text-gray-500 shadow-sm cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap Toko</label>
                <textarea name="store_address" rows="3"
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">{{ old('store_address', $user->store_address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Buka</label>
                    <input type="time" name="open_time" value="{{ old('open_time', $user->open_time) }}"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tutup</label>
                    <input type="time" name="close_time" value="{{ old('close_time', $user->close_time) }}"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold rounded-xl shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection