<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
         <p>Selamat datang, {{ auth()->user()->name }}</p>
    <ul class="list-disc ml-6 mt-4">
        <li><a href="{{ route('admin.revenue.index') }}" class="text-blue-600">Lihat Laporan Revenue</a></li>
    </ul>
    
                <p class="text-gray-500">Lihat, edit, atau hapus pengguna.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow">
                <h2 class="text-xl font-semibold">Kelola Motor</h2>
                <p class="text-gray-500">Cek motor yang didaftarkan pemilik.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow">
                <h2 class="text-xl font-semibold">Laporan Keuangan</h2>
                <p class="text-gray-500">Pantau bagi hasil & pembayaran.</p>
            </div>
        </div>
    </div>
</x-app-layout>
