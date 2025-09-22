<x-app-layout>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Set Tarif Motor</h1>

    <div class="mb-6 p-4 bg-white rounded-2xl shadow">
      <p><strong>Merk:</strong> {{ $motor->brand }} ({{ $motor->type_cc }})</p>
      <p><strong>Plat:</strong> {{ $motor->plate_number }}</p>
      <p><strong>Harga Dasar:</strong> Rp{{ number_format($motor->base_price ?? 0) }}</p>
    </div>

    <form action="{{ route('admin.motors.update',$motor) }}" method="POST" class="space-y-4">
      @csrf @method('PUT')

      <input type="number" name="daily_rate" value="{{ $motor->rentalRates->daily_rate ?? '' }}"
             class="w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
             placeholder="Tarif Harian" required>

      <input type="number" name="weekly_rate" value="{{ $motor->rentalRates->weekly_rate ?? '' }}"
             class="w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
             placeholder="Tarif Mingguan">

      <input type="number" name="monthly_rate" value="{{ $motor->rentalRates->monthly_rate ?? '' }}"
             class="w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
             placeholder="Tarif Bulanan">

      <button type="submit"
              class="w-full py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow">
        Simpan Tarif
      </button>
    </form>
  </div>
</x-app-layout>
