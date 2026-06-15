<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<nav class="flex justify-between items-center bg-amber-700 shadow px-6 py-3 text-white">
    <span class="font-bold text-xl"> Kasir Sate Kambing</span>
    <div class="flex items-center gap-6 text-sm">
        <a href="{{ route('kasir') }}" class="hover:underline">🏠 Kasir</a>
        <a href="{{ route('products.index') }}" class="hover:underline">📦 Produk</a>
        <a href="{{ route('categories.index') }}" class="hover:underline">📋 Kategori</a>
        <a href="{{ route('laporan') }}" class="hover:underline">📊 Laporan</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="hover:underline">🚪 Logout</button>
        </form>
    </div>
</nav>

<main class="p-4">
    @if(session('success'))
        <div class="bg-green-100 mb-4 px-4 py-2 border border-green-300 rounded-lg text-green-800">
            ✅ {{ session('success') }}
        </div>
    @endif
    @yield('content')
</main>

</body>
</html>