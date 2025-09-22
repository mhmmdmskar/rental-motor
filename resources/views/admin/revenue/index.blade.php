<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Laporan Revenue Sharing</h1>

        <div class="mb-4">
            <p><strong>Total Owner:</strong> Rp{{ number_format($totalOwner) }}</p>
            <p><strong>Total Admin:</strong> Rp{{ number_format($totalAdmin) }}</p>
            <p><strong>Total Semua Transaksi:</strong> Rp{{ number_format($totalAll) }}</p>
        </div>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Booking</th>
                    <th class="border p-2">Motor</th>
                    <th class="border p-2">Pemilik</th>
                    <th class="border p-2">Owner Share</th>
                    <th class="border p-2">Admin Share</th>
                    <th class="border p-2">Tanggal Settle</th>
                </tr>
            </thead>
            <tbody>
                @foreach($revenues as $r)
                <tr>
                    <td class="border p-2">#{{ $r->booking_id }}</td>
                    <td class="border p-2">{{ $r->booking->motor->brand }} ({{ $r->booking->motor->plate_number }})</td>
                    <td class="border p-2">{{ $r->booking->motor->owner->name }}</td>
                    <td class="border p-2">Rp{{ number_format($r->owner_share) }}</td>
                    <td class="border p-2">Rp{{ number_format($r->admin_share) }}</td>
                    <td class="border p-2">{{ $r->settled_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
