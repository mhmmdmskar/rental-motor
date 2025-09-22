<x-app-layout>
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">Upload Bukti Pembayaran</h1>

        <form action="{{ route('payments.store', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Jumlah Bayar</label>
                <input type="text" value="Rp{{ number_format($booking->price) }}" disabled
                       class="w-full border rounded p-2 bg-gray-100">
            </div>

            <div>
                <label class="block font-medium">Upload Bukti</label>
                <input type="file" name="proof" class="w-full border p-2 rounded" required>
                @error('proof')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Upload</button>
        </form>
    </div>
</x-app-layout>
