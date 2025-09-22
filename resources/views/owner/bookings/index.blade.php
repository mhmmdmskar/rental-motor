<x-app-layout><x-app-layout>

    <x-slot name="title">Booking Masuk</x-slot>    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">Booking Masuk</h1>

    <div class="space-y-6">

        <!-- Filter dan Pencarian -->        <table class="w-full border-collapse">

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">            <thead>

            <div class="p-6 border-b border-gray-200">                <tr class="bg-gray-100">

                <form action="{{ route('owner.bookings.index') }}" method="GET" class="space-y-4 sm:flex sm:items-center sm:space-y-0 sm:space-x-4">                    <th class="border p-2">Penyewa</th>

                    <div class="flex-1">                    <th class="border p-2">Motor</th>

                        <label for="status" class="block text-sm font-medium text-gray-700">Status Booking</label>                    <th class="border p-2">Tanggal</th>

                        <select name="status" id="status"                     <th class="border p-2">Durasi</th>

                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"                    <th class="border p-2">Harga</th>

                                onchange="this.form.submit()">                    <th class="border p-2">Status</th>

                            <option value="">Semua Status</option>                    <th class="border p-2">Aksi</th>

                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>                </tr>

                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>            </thead>

                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Disewa</option>            <tbody>

                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>                @foreach($bookings as $b)

                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>                <tr>

                        </select>                    <td class="border p-2">{{ $b->renter->name }}</td>

                    </div>                    <td class="border p-2">{{ $b->motor->brand }} ({{ $b->motor->plate_number }})</td>

                    <td class="border p-2">{{ $b->start_date }} - {{ $b->end_date }}</td>

                    <div class="flex-1">                    <td class="border p-2">{{ ucfirst($b->duration_type) }}</td>

                        <label for="motor" class="block text-sm font-medium text-gray-700">Motor</label>                    <td class="border p-2">Rp{{ number_format($b->price) }}</td>

                        <select name="motor_id" id="motor"                     <td class="border p-2">

                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"                        <span class="px-2 py-1 rounded bg-gray-200">{{ $b->status }}</span>

                                onchange="this.form.submit()">                    </td>

                            <option value="">Semua Motor</option>                    <td class="border p-2 flex gap-2">

                            @foreach($motors as $motor)                        @if($b->status == 'pending')

                                <option value="{{ $motor->id }}" {{ request('motor_id') == $motor->id ? 'selected' : '' }}>                            <form action="{{ route('owner.bookings.approve',$b) }}" method="POST">

                                    {{ $motor->name }}                                @csrf

                                </option>                                <button class="px-3 py-1 bg-green-600 text-white rounded">Approve</button>

                            @endforeach                            </form>

                        </select>                            <form action="{{ route('owner.bookings.reject',$b) }}" method="POST">

                    </div>                                @csrf

                                <button class="px-3 py-1 bg-red-600 text-white rounded">Reject</button>

                    <div class="flex-1">                            </form>

                        <label for="search" class="block text-sm font-medium text-gray-700">Cari Penyewa</label>                        @else

                        <div class="mt-1 relative rounded-md shadow-sm">                            <span class="text-gray-500">-</span>

                            <input type="text" name="search" id="search"                         @endif

                                   class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-3 pr-10 py-2 sm:text-sm border-gray-300 rounded-md"                     </td>

                                   placeholder="Nama penyewa..."                </tr>

                                   value="{{ request('search') }}">                @endforeach

                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">            </tbody>

                                <button type="submit" class="text-gray-400 hover:text-gray-500">        </table>

                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">    </div>

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" </x-app-layout>

                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Booking -->
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Detail Booking
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Motor
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <p class="text-gray-500">{{ $booking->user->email }}</p>
                                        <p class="text-gray-500 mt-1">
                                            {{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}
                                        </p>
                                        <p class="text-gray-500">
                                            Durasi: {{ $booking->duration }} hari
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($booking->motor->image_url)
                                            <img class="h-10 w-10 rounded-lg object-cover mr-3" 
                                                 src="{{ $booking->motor->image_url }}" 
                                                 alt="{{ $booking->motor->name }}">
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $booking->motor->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $booking->motor->license_plate }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($booking->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Menunggu Konfirmasi
                                        </span>
                                    @elseif($booking->status === 'approved')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Disetujui
                                        </span>
                                    @elseif($booking->status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Sedang Disewa
                                        </span>
                                    @elseif($booking->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <p class="font-medium text-gray-900">
                                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                        </p>
                                        @if($booking->payment)
                                            <p class="text-xs text-green-600">Pembayaran diterima</p>
                                        @else
                                            <p class="text-xs text-yellow-600">Menunggu pembayaran</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    @if($booking->status === 'pending')
                                        <div class="flex justify-end space-x-2">
                                            <form action="{{ route('owner.bookings.approve', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-green-600 hover:text-green-900">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('owner.bookings.reject', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <a href="#" class="text-blue-600 hover:text-blue-900">
                                            Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Belum ada booking yang masuk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>