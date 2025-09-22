<x-app-layout>
    <x-slot name="title">Laporan Pendapatan</x-slot>

    <div class="space-y-6">
        <!-- Filter Periode -->
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <form action="{{ route('owner.reports.index') }}" method="GET" class="flex items-center space-x-4">
                    <div class="flex-1">
                        <label for="period" class="block text-sm font-medium text-gray-700">Periode</label>
                        <select name="period" id="period" 
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
                                onchange="this.form.submit()">
                            <option value="weekly" {{ request('period', 'weekly') === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                            <option value="monthly" {{ request('period') === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                            <option value="yearly" {{ request('period') === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Total Pendapatan -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Total Pendapatan</h3>
                <p class="mt-2 text-3xl font-semibold text-gray-900">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
                @if($revenueTrend > 0)
                    <p class="mt-2 text-sm text-green-600 flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        {{ number_format($revenueTrend, 1) }}% dari periode sebelumnya
                    </p>
                @elseif($revenueTrend < 0)
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/>
                        </svg>
                        {{ number_format(abs($revenueTrend), 1) }}% dari periode sebelumnya
                    </p>
                @else
                    <p class="mt-2 text-sm text-gray-500">Tidak ada perubahan</p>
                @endif
            </div>

            <!-- Total Booking -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Total Booking</h3>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalBookings }}</p>
                <p class="mt-2 text-sm text-gray-500">Booking dalam periode ini</p>
            </div>

            <!-- Rata-rata Durasi Sewa -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Rata-rata Durasi Sewa</h3>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($averageDuration, 1) }} hari</p>
                <p class="mt-2 text-sm text-gray-500">Per booking</p>
            </div>

            <!-- Motor Tersewa -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500">Motor Tersewa</h3>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $rentedMotors }}</p>
                <p class="mt-2 text-sm text-gray-500">Dari {{ $totalMotors }} motor</p>
            </div>
        </div>

        <!-- Grafik Pendapatan -->
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Grafik Pendapatan</h2>
            </div>
            <div class="p-6">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>

        <!-- Motor Terpopuler -->
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Motor Terpopuler</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($popularMotors as $motor)
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                @if($motor->image_url)
                                    <img class="h-16 w-16 rounded-lg object-cover" 
                                         src="{{ $motor->image_url }}" 
                                         alt="{{ $motor->name }}">
                                @endif
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $motor->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $motor->bookings_count }} booking</p>
                                    <p class="text-sm text-gray-500">
                                        Pendapatan: Rp {{ number_format($motor->total_revenue, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium
                                            {{ $motor->availability_rate >= 70 ? 'bg-green-100 text-green-800' : 
                                               ($motor->availability_rate >= 40 ? 'bg-yellow-100 text-yellow-800' : 
                                                'bg-red-100 text-red-800') }}">
                                    {{ number_format($motor->availability_rate, 0) }}% tersedia
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('revenueChart').getContext('2d');
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($chartData['labels']),
                        datasets: [{
                            label: 'Pendapatan',
                            data: @json($chartData['data']),
                            borderColor: '#4F46E5',
                            backgroundColor: '#4F46E510',
                            fill: true,
                            tension: 0.4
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
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>