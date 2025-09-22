@extends('layouts.owner')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Daftar Motor Saya</h1>
    <a href="{{ route('motors.create') }}"
       class="flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-semibold shadow hover:opacity-90 transition">
        +
        Tambah Motor
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
  @foreach($motors as $motor)
    <!-- card motor sama seperti punya kamu -->
  @endforeach
</div>
@endsection
