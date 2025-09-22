<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Pembayaran</h1>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Booking</th>
                    <th class="border p-2">Penyewa</th>
                    <th class="border p-2">Motor</th>
                    <th class="border p-2">Jumlah</th>
                    <th class="border p-2">Bukti</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $p)
                <tr>
                    <td class="border p-2">#{{ $p->booking_id }}</td>
                    <td class="border p-2">{{ $p->booking->renter->name }}</td>
                    <td class="border p-2">{{ $p->booking->motor->brand }} ({{ $p->booking->motor->plate_number }})</td>
                    <td class="border p-2">Rp{{ number_format($p->amount) }}</td>
                    <td class="border p-2">
                        <a href="{{ asset('storage/'.$p->proof) }}" target="_blank" class="text-blue-600">Lihat Bukti</a>
                    </td>
                    <td class="border p-2">
                        <span class="px-2 py-1 rounded bg-gray-200">{{ $p->status }}</span>
                    </td>
                    <td class="border p-2 flex gap-2">
                        @if($p->status == 'pending')
                            <form action="{{ route('admin.payments.approve',$p) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 bg-green-600 text-white rounded">Approve</button>
                            </form>
                            <form action="{{ route('admin.payments.reject',$p) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 bg-red-600 text-white rounded">Reject</button>
                            </form>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
