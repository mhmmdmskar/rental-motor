<x-app-layout>
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Motor (Admin)</h1>

    <table class="w-full border-collapse bg-white shadow rounded-2xl overflow-hidden">
      <thead class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
        <tr>
          <th class="p-3">Pemilik</th>
          <th class="p-3">Motor</th>
          <th class="p-3">Plat</th>
          <th class="p-3">Harga Dasar</th>
          <th class="p-3">Tarif</th>
          <th class="p-3">Status</th>
          <th class="p-3">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y text-sm">
        @foreach($motors as $motor)
          <tr>
            <td class="p-3">{{ $motor->owner->name }}</td>
            <td class="p-3">{{ $motor->brand }} ({{ $motor->type_cc }})</td>
            <td class="p-3">{{ $motor->plate_number }}</td>
            <td class="p-3">Rp{{ number_format($motor->base_price ?? 0) }}</td>
            <td class="p-3">
              @if($motor->rentalRates)
                Rp{{ number_format($motor->rentalRates->daily_rate) }}/hari
              @else
                <span class="text-red-500">Belum diatur</span>
              @endif
            </td>
            <td class="p-3">
              <span class="px-3 py-1 rounded-full text-xs font-medium
                {{ $motor->status === 'available' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                {{ ucfirst($motor->status) }}
              </span>
            </td>
            <td class="p-3">
              <a href="{{ route('admin.motors.edit',$motor) }}"
                 class="px-3 py-2 text-xs rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                Set Tarif
              </a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</x-app-layout>
