<x-app-layout>
    <div class="p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Buat Booking</h1>
        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
            @csrf
            <label>Motor</label>
            <select name="motor_id" class="w-full border p-2 rounded" required>
                <option value="">Pilih motor</option>
                @foreach($motors as $m)
                    <option value="{{ $m->id }}">
                        {{ $m->brand }} ({{ $m->plate_number }}) - 
                        Rp{{ number_format($m->rentalRates->daily_rate ?? 0) }}/hari
                    </option>
                @endforeach
            </select>

            <div>
                <label>Durasi</label>
                <select name="duration_type" class="w-full border p-2 rounded" required>
                    <option value="daily">Harian</option>
                    <option value="weekly">Mingguan</option>
                    <option value="monthly">Bulanan</option>
                </select>
            </div>

            <input type="date" name="start_date" class="w-full border p-2 rounded" required>
            <input type="date" name="end_date" class="w-full border p-2 rounded" required>

            <button class="px-4 py-2 bg-green-600 text-white rounded">Booking</button>
        </form>
    </div>
</x-app-layout>
