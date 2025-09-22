<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    
    <div class="space-y-6">
        <!-- Statistik Utama -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Motor -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Motor</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalMotors }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('owner.motors.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        Lihat semua motor →
                    </a>
                </div>
            </div>

            <!-- Booking Aktif -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Booking Aktif</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $activeBookings }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('owner.bookings.index') }}" class="text-sm text-green-600 hover:text-green-800">
                        Lihat semua booking →
                    </a>
                </div>
            </div>

            <!-- Pendapatan Bulan Ini -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pendapatan Bulan Ini</p>
                        <p class="text-2xl font-semibold text-gray-900">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('owner.reports.index') }}" class="text-sm text-purple-600 hover:text-purple-800">
                        Lihat laporan lengkap →
                    </a>
                </div>
            </div>
        </div>

        <!-- Booking Terbaru -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Booking Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentBookings as $booking)
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    @if($booking->status === 'pending')
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-0.5 rounded-full">Menunggu</span>
                                    @elseif($booking->status === 'approved')
                                        <span class="bg-green-100 text-green-800 text-xs px-2.5 py-0.5 rounded-full">Disetujui</span>
                                    @elseif($booking->status === 'active')
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded-full">Aktif</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs px-2.5 py-0.5 rounded-full">{{ $booking->status }}</span>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $booking->motor->name }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $booking->user->name }} · {{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        Belum ada booking terbaru
                    </div>
                @endforelse
            </div>
            @if($recentBookings->isNotEmpty())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <a href="{{ route('owner.bookings.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        Lihat semua booking →
                    </a>
                </div>
            @endif
        </div>

        <!-- Motor Tersedia -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Motor Tersedia</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($availableMotors as $motor)
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-16 w-16">
                                <img class="h-16 w-16 rounded-lg object-cover" 
                                     src="{{ $motor->image_url }}" 
                                     alt="{{ $motor->name }}">
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $motor->name }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $motor->type }} · {{ $motor->year }}
                                </p>
                                <p class="text-sm font-medium text-green-600">
                                    Rp {{ number_format($motor->daily_rate, 0, ',', '.') }} / hari
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        Belum ada motor yang tersedia
                    </div>
                @endforelse
            </div>
            @if($availableMotors->isNotEmpty())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <a href="{{ route('owner.motors.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        Kelola motor →
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>