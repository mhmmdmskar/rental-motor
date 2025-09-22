<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Penyewaan Motor</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="flex bg-gray-50">
    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-lg h-screen fixed">
        <div class="p-6 font-bold text-xl border-b">
            Penyewaan Motor
        </div>
        <nav class="mt-4 space-y-2 px-4">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.motors.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.motors.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Manajemen Motor
            </a>
            <a href="{{ route('admin.revenue.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.revenue.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Laporan Revenue
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    {{-- Content --}}
    <main class="flex-1 ml-64 p-6">
        {{ $slot }}
    </main>
</body>
</html>
