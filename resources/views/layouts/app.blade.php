<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white shadow-md">
            <div class="p-4 border-b">
                <h1 class="text-xl font-bold text-gray-800">Penyewaan Motor</h1>
            </div>
            <nav class="p-4 space-y-2">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Dashboard</a>
                    <a href="{{ route('admin.revenue.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Laporan Revenue</a>
                @endif

                @if(auth()->user()->role === 'pemilik')
                    <a href="{{ route('pemilik.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Dashboard</a>
                    <a href="{{ route('motors.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Motor Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Booking Masuk</a>
                @endif

                @if(auth()->user()->role === 'penyewa')
                    <a href="{{ route('penyewa.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Dashboard</a>
                    <a href="{{ route('bookings.create') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Cari Motor</a>
                    <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Booking Saya</a>
                    <a href="{{ route('payments.index') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Pembayaran</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded hover:bg-red-100 text-red-600">Logout</button>
                </form>
            </nav>
        </aside>

        {{-- Content --}}
        <main class="flex-1">
            <div class="p-6">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
