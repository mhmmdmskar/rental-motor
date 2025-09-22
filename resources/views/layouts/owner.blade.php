<!DOCTYPE html><!DOCTYPE html>

<html lang="id"><html lang="id">

<head><head>

    <meta charset="UTF-8">    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Penyewaan Motor') }} - {{ $title ?? 'Dashboard Pemilik' }}</title>    <title>{{ config('app.name', 'Penyewaan Motor') }} - Dashboard Pemilik</title>

    <link rel="preconnect" href="https://fonts.bunny.net">    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head></head>

<body class="font-sans antialiased bg-gray-50"><body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen">    <div class="min-h-screen">

        <!-- Sidebar -->        <!-- Sidebar -->

        <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 z-20 shadow-sm">        <aside class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-indigo-700 to-purple-700 text-white shadow-lg">

            <div class="flex flex-col h-full">            <!-- Logo -->

                <!-- Logo -->            <div class="p-6">

                <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">                <h1 class="text-2xl font-bold tracking-tight">

                    <div>                    Pemilik Motor

                        <h1 class="text-xl font-semibold text-gray-800">PenyewaanMotor</h1>                </h1>

                        <p class="text-sm text-gray-500">Panel Pemilik</p>                <p class="text-indigo-200 text-sm mt-1">Management Dashboard</p>

                    </div>            </div>

                </div>

            <!-- Navigation -->

                <!-- Navigation -->            <nav class="mt-4 px-4 space-y-2">

                <nav class="flex-1 p-4 space-y-1">                <a href="{{ route('owner.dashboard') }}"

                    <a href="{{ route('owner.dashboard') }}"                    class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 

                       class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-150 ease-in-out                          {{ request()->routeIs('owner.dashboard') ? 'bg-white/10' : 'hover:bg-white/5' }}">

                              {{ request()->routeIs('owner.dashboard') ? 'bg-gray-100' : '' }}">                    <svg class="w-5 h-5 mr-3 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"                               d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />

                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />                    </svg>

                        </svg>                    <span>Dashboard</span>

                        <span>Dashboard</span>                </a>

                    </a>                <a href="{{ route('motors.index') }}"

                   class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 

                    <a href="{{ route('owner.motors.index') }}"                           {{ request()->routeIs('motors.*') ? 'bg-white/10' : 'hover:bg-white/5' }}">

                       class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-150 ease-in-out                    <svg class="w-5 h-5 mr-3 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                              {{ request()->routeIs('owner.motors.*') ? 'bg-gray-100' : '' }}">                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">                              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"                     </svg>

                                  d="M13 10V3L4 14h7v7l9-11h-7z" />                    <span>Data Motor</span>

                        </svg>                </a>

                        <span>Motor Saya</span>                <a href="{{ route('owner.bookings.index') }}"

                    </a>                   class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 

                          {{ request()->routeIs('owner.bookings.*') ? 'bg-white/10' : 'hover:bg-white/5' }}">

                    <a href="{{ route('owner.bookings.index') }}"                     <svg class="w-5 h-5 mr-3 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                       class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-150 ease-in-out                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                              {{ request()->routeIs('owner.bookings.*') ? 'bg-gray-100' : '' }}">                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">                    </svg>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"                     <span>Booking</span>

                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />                </a>

                        </svg>                <a href="{{ route('owner.reports.index') }}"

                        <span>Booking</span>                   class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 

                    </a>                          {{ request()->routeIs('owner.reports.*') ? 'bg-white/10' : 'hover:bg-white/5' }}">

                    <svg class="w-5 h-5 mr-3 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <a href="{{ route('owner.reports.index') }}"                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                       class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-150 ease-in-out                              d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                              {{ request()->routeIs('owner.reports.*') ? 'bg-gray-100' : '' }}">                    </svg>

                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">                    <span>Laporan</span>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"                 </a>

                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />            </nav>

                        </svg>

                        <span>Laporan</span>            <!-- User Profile & Logout -->

                    </a>            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-indigo-600/50">

                </nav>                <div class="flex items-center mb-4 px-4">

                    <div class="w-8 h-8 rounded-full bg-indigo-500/30 flex items-center justify-center">

                <!-- User Menu -->                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                <div class="border-t border-gray-200">                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                    <div class="p-4">                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />

                        <div class="flex items-center space-x-3">                        </svg>

                            <div class="flex-shrink-0">                    </div>

                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">                    <div class="ml-3">

                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"                         <p class="text-xs text-indigo-200">Pemilik Motor</p>

                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />                    </div>

                                    </svg>                </div>

                                </div>                

                            </div>                <form method="POST" action="{{ route('logout') }}">

                            <div class="flex-1 min-w-0">                    @csrf

                                <p class="text-sm font-medium text-gray-900 truncate">                    <button type="submit"

                                    {{ auth()->user()->name }}                            class="w-full px-4 py-2 text-sm bg-red-600/20 text-red-100 rounded-lg 

                                </p>                                   hover:bg-red-600/30 transition-colors duration-200 flex items-center justify-center">

                                <p class="text-sm text-gray-500 truncate">                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    Pemilik Motor                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 

                                </p>                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />

                            </div>                        </svg>

                            <form method="POST" action="{{ route('logout') }}">                        Logout

                                @csrf                    </button>

                                <button type="submit" class="text-sm text-red-600 hover:text-red-800">                </form>

                                    Keluar            </div>

                                </button>        </aside>

                            </form>

                        </div>        <!-- Content -->

                    </div>        <main class="pl-64">

                </div>            <div class="py-6">

            </div>                <div class="mx-auto px-6">

        </aside>                    @yield('content')

                </div>

        <!-- Main Content -->            </div>

        <div class="pl-64">        </main>

            <!-- Top Bar -->    </div>

            <header class="bg-white border-b border-gray-200"></body>

                <div class="px-4 sm:px-6 lg:px-8"></html>

                    <div class="flex items-center justify-between h-16">
                        <h1 class="text-lg font-medium text-gray-900">
                            {{ $header ?? $title ?? 'Dashboard' }}
                        </h1>
                        
                        <!-- Header Actions -->
                        <div class="flex items-center space-x-4">
                            @isset($headerActions)
                                {{ $headerActions }}
                            @endisset
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <!-- Status Messages -->
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">
                                    {{ session('error') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Main Content -->
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>