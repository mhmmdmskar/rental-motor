<x-app-layout>
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">Daftar Pembayaran</h1>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Booking</th>
                    <th class="border p-2">Jumlah</th>
                    <th class="border p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $p)
                <tr>
                    <td class="border p-2">Booking #{{ $p->booking_id }}</td>
                    <td class="border p-2">Rp{{ number_format($p->amount) }}</td>
                    <td class="border p-2">{{ ucfirst($p->status) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
