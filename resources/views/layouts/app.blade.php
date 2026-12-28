<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>foodLand - Mitra</title>
    <link rel="icon" type="image/png" href="{{ asset('images/surplus foodwise logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F9F7F2] text-gray-800 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#2E7D32] text-white flex flex-col justify-between shrink-0">
            <div>
                <!-- Logo foodLand -->
                <div class="flex items-center gap-3 px-4 py-4 border-b border-green-700/60">
                    <img src="{{ asset('images/surplus foodwise logo.png') }}" alt="Logo foodLand" class="w-10 h-10 object-contain rounded-lg bg-white p-0.5">
                    <span class="text-xl font-bold tracking-tight text-white">foodLand</span>
                </div>

                <!-- Navigasi -->
                <nav class="p-4 space-y-1.5 text-sm font-medium">
                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white text-[#2E7D32] font-semibold' : 'text-green-50 hover:bg-green-700' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('menus.index') }}"
                        class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('menus.*') ? 'bg-white text-[#2E7D32] font-semibold' : 'text-green-50 hover:bg-green-700' }}">
                        Kelola Menu
                    </a>
                    <a href="{{ route('orders.index') }}"
                        class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('orders.*') ? 'bg-white text-[#2E7D32] font-semibold' : 'text-green-50 hover:bg-green-700' }}">
                        Pesanan &amp; QR
                    </a>
                    <a href="{{ route('reviews.index') }}"
                        class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('reviews.*') ? 'bg-white text-[#2E7D32] font-semibold' : 'text-green-50 hover:bg-green-700' }}">
                        Ulasan
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-white text-[#2E7D32] font-semibold' : 'text-green-50 hover:bg-green-700' }}">
                        Profil Mitra
                    </a>
                </nav>
            </div>

            <!-- User & Logout -->
            <div class="p-4 border-t border-green-700/60">
                @auth
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-full bg-white overflow-hidden flex items-center justify-center shrink-0">
                            @if(auth()->user()->store_logo)
                                <img src="{{ asset('storage/' . auth()->user()->store_logo) }}" alt="Foto Toko" class="w-full h-full object-cover">
                            @else
                                <span class="text-xs font-bold text-[#2E7D32]">{{ strtoupper(substr(auth()->user()->store_name ?? 'F', 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->store_name ?? 'Mitra foodLand' }}</p>
                            <p class="text-xs text-green-200 truncate">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2 rounded-xl bg-green-800 hover:bg-green-900 text-white text-sm font-medium transition">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>