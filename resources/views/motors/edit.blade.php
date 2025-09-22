<x-app-layout>
  <div class="p-6 max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Motor</h1>

    <form action="{{ route('motors.update',$motor) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
      @csrf @method('PUT')

      {{-- Brand --}}
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
               viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16l4-4m0 0l4-4m-4 4h12"/>
          </svg>
        </span>
        <input type="text" name="brand" value="{{ $motor->brand }}"
               class="pl-10 w-full rounded-2xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
               required>
      </div>

      {{-- Type CC --}}
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
               fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6v6l4 2"/>
          </svg>
        </span>
        <select name="type_cc"
                class="pl-10 w-full rounded-2xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
                required>
          <option value="100cc" @selected($motor->type_cc=='100cc')>100cc</option>
          <option value="125cc" @selected($motor->type_cc=='125cc')>125cc</option>
          <option value="150cc" @selected($motor->type_cc=='150cc')>150cc</option>
        </select>
      </div>

      {{-- Plate --}}
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
               fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 7h18M3 12h18M3 17h18"/>
          </svg>
        </span>
        <input type="text" name="plate_number" value="{{ $motor->plate_number }}"
               class="pl-10 w-full rounded-2xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
               required>
      </div>

      {{-- Photo --}}
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
               fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 5h12M9 3v2m-6 4h18M9 12l2 2 4-4"/>
          </svg>
        </span>
        <input type="file" name="photo"
               class="pl-10 w-full rounded-2xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
      </div>

      {{-- Base Price --}}
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
               fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8c-1.657 0-3 1.343-3 3v1h6v-1c0-1.657-1.343-3-3-3z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5 13h14a2 2 0 012 2v1H3v-1a2 2 0 012-2z"/>
          </svg>
        </span>
        <input type="number" name="base_price" value="{{ $motor->base_price }}"
               class="pl-10 w-full rounded-2xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600"
               placeholder="Harga Dasar">
      </div>

      {{-- Button --}}
      <button class="w-full py-4 flex items-center justify-center gap-2 rounded-2xl font-bold text-white bg-gradient-to-r from-yellow-500 to-orange-500 shadow-lg hover:opacity-90 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5 13l4 4L19 7"/>
        </svg>
        Update Motor
      </button>
    </form>
  </div>
</x-app-layout>
