@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Booking Status Chart
    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    new Chart(bookingCtx, {
        type: 'doughnut',
        data: {
            labels: ['Selesai', 'Aktif', 'Menunggu'],
            datasets: [{
                data: [{{ $completedBookings }}, {{ $activeBookings }}, {{ $pendingBookings }}],
                backgroundColor: ['#10B981', '#3B82F6', '#F59E0B']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Monthly Spending Chart
    const spendingCtx = document.getElementById('spendingChart').getContext('2d');
    new Chart(spendingCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyLabels) !!},
            datasets: [{
                label: 'Total Pengeluaran',
                data: {!! json_encode($monthlySpending) !!},
                borderColor: '#3B82F6',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush

<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Section with Glass Effect -->
            <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-3xl p-6 mb-6
                        border border-gray-200 dark:border-gray-700 shadow-xl">
                <h1 class="text-2xl font-bold mb-2">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-gray-600 dark:text-gray-300">Siap untuk petualangan baru dengan motor pilihan?</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg
                            transform transition-all hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Booking</p>
                            <h3 class="text-2xl font-bold">{{ $totalBookings }}</h3>
                        </div>
                        <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg
                            transform transition-all hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Pengeluaran</p>
                            <h3 class="text-2xl font-bold">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
                        </div>
                        <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg
                            transform transition-all hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Motor Disewa</p>
                            <h3 class="text-2xl font-bold">{{ $activeBookings }}</h3>
                        </div>
                        <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg
                            transform transition-all hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Rating Rata-rata</p>
                            <h3 class="text-2xl font-bold">{{ number_format($averageRating, 1) }} ⭐</h3>
                        </div>
                        <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Booking Status Chart -->
                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg">
                    <h3 class="text-lg font-semibold mb-4">Status Booking</h3>
                    <canvas id="bookingChart" class="w-full max-h-64"></canvas>
                </div>

                <!-- Monthly Spending Chart -->
                <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                            border border-gray-200 dark:border-gray-700 shadow-lg">
                    <h3 class="text-lg font-semibold mb-4">Pengeluaran Bulanan</h3>
                    <canvas id="spendingChart" class="w-full max-h-64"></canvas>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('motors.index') }}" 
                   class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                          border border-gray-200 dark:border-gray-700 shadow-lg
                          transform transition-all hover:scale-105 hover:shadow-xl
                          flex items-center space-x-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold">Cari Motor</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Temukan motor sesuai kebutuhan</p>
                    </div>
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                          border border-gray-200 dark:border-gray-700 shadow-lg
                          transform transition-all hover:scale-105 hover:shadow-xl
                          flex items-center space-x-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold">Riwayat Booking</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Lihat status pemesanan</p>
                    </div>
                </a>

                <a href="{{ route('payments.index') }}"
                   class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50 rounded-2xl p-6
                          border border-gray-200 dark:border-gray-700 shadow-lg
                          transform transition-all hover:scale-105 hover:shadow-xl
                          flex items-center space-x-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold">Riwayat Pembayaran</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola pembayaran</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
