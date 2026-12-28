<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mitra - foodLand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#FFF8F0] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-orange-100 p-8">
        <!-- Logo Bulat -->
        <div class="flex flex-col items-center mb-6">
            <div class="flex flex-col items-center gap-2">
                <img src="{{ asset('images/surplus foodwise logo.png') }}" alt="Logo foodLand" class="w-16 h-16 object-contain rounded-xl bg-white p-1">
            </div>
            <h1 class="text-2xl font-bold text-gray-900">foodLand Mitra</h1>
            <p class="text-sm text-gray-500 mt-1">Masuk untuk kelola diskon tutup warung</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-600 text-sm border border-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] focus:border-[#2E7D32] outline-none text-sm"
                       placeholder="resto@foodland.id">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#2E7D32] focus:border-[#2E7D32] outline-none text-sm"
                       placeholder="••••••••">
            </div>

            <button type="submit"
                    class="w-full bg-[#2E7D32] hover:bg-[#1B5E20] text-white font-semibold py-2.5 rounded-xl transition text-sm shadow-sm">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>