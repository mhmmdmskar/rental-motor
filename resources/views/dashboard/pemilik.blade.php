@extends('layouts.owner')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Pemilik</h1>
        <p class="text-gray-500 mt-2">Halo <span class="font-semibold">{{ auth()->user()->name }}</span>, kelola motormu dengan mudah 🚀</p>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('motors.index') }}" 
           class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition cursor-pointer flex flex-col items-center">
            <div class="bg-indigo-100 text-indigo-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
                🏍️
            </div>
            <h2 class="text-xl font-semibold">Motor Saya</h2>
            <p class="text-gray-500 mt-2 text-center">Kelola data motor yang kamu sewakan.</p>
        </a>

        <a href="{{ route('owner.bookings.index') }}" 
           class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition cursor-pointer flex flex-col items-center">
            <div class="bg-blue-100 text-blue-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
                📑
            </div>
            <h2 class="text-xl font-semibold">Booking Masuk</h2>
            <p class="text-gray-500 mt-2 text-center">Lihat penyewa yang ingin menggunakan motormu.</p>
        </a>
    </div>
</div>
@endsection
