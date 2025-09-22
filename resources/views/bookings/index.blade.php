<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Riwayat Booking Saya</h1>
        <a href="{{ route('bookings.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg">+ Buat Booking</a>

        <div class="mt-6">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">Motor</th>
                        <th class="border p-2">Tanggal</th>
                        <th class="border p-2">Durasi</th>
                        <th class="border p-2">Harga</th>
                        <th class="border p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    <tr>
                        <td class="border p-2">{{ $b->motor->brand }} ({{ $b->motor->plate_number }})</td>
                        <td class="border p-2">{{ $b->start_date }} - {{ $b->end_date }}</td>
                        <td class="border p-2">{{ ucfirst($b->duration_type) }}</td>
                        <td class="border p-2">Rp{{ number_format($b->price) }}</td>
                        <td class="border p-2">
                            <span class="px-2 py-1 rounded bg-gray-200">{{ $b->status }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
