<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Penyewaan Motor</title>
  <style>
    /* Lock biar ga bisa digeser kiri-kanan */
    html, body {
      overflow-x: hidden;
    }
  </style>
  @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-gray-50 via-white to-gray-100 text-gray-900">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-50 bg-white/70 backdrop-blur-lg border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 h-16 flex items-center justify-between">
      <a href="#" class="font-bold text-lg tracking-tight">🏍️ Penyewaan Motor</a>
    </div>
  </header>

  <!-- HERO -->
  <section id="home" class="relative min-h-screen flex items-center">
    <!-- Background effect -->
    <div class="absolute inset-0 -z-10">
      <div class="absolute -top-40 -left-20 w-[500px] h-[500px] bg-indigo-200 rounded-full blur-[150px] opacity-30"></div>
      <div class="absolute -bottom-40 -right-20 w-[600px] h-[600px] bg-blue-200 rounded-full blur-[180px] opacity-30"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <!-- Left -->
      <div>
        <h1 class="text-5xl lg:text-6xl font-extrabold mb-6 leading-tight">
          Sewa Motor <span class="text-indigo-600">Sat-Set</span>, Aman, Harga Jujur.
        </h1>
        <p class="text-lg text-gray-600 mb-8">Pesan motor kapanpun dengan mudah untuk kerja, liburan, atau dadakan 🚀</p>

        <!-- Search bar -->
        <form class="flex flex-col sm:flex-row gap-3 mb-6">
          <input type="text" placeholder="📍 Kota / Lokasi"
                 class="flex-1 rounded-2xl border px-4 py-3 bg-white/70 backdrop-blur focus:ring-2 focus:ring-indigo-600">
          <input type="date"
                 class="rounded-2xl border px-4 py-3 bg-white/70 backdrop-blur focus:ring-2 focus:ring-indigo-600">
          <button type="button"
                  class="rounded-2xl bg-indigo-600 text-white px-6 py-3 font-medium hover:bg-indigo-700 shadow">
            Cari Motor
          </button>
        </form>

        <!-- Badges -->
        <div class="flex flex-wrap gap-4 text-sm text-gray-600">
          <span class="bg-white px-4 py-2 rounded-full shadow">⭐ 4.8/5 dari 12k+ ulasan</span>
          <span class="bg-white px-4 py-2 rounded-full shadow">🔒 Pembayaran Aman</span>
          <span class="bg-white px-4 py-2 rounded-full shadow">🕒 Support 24/7</span>
        </div>
      </div>

      <!-- Right (Auth card) -->
      <div class="lg:justify-self-end">
        <div id="auth-card" class="w-full max-w-lg mx-auto bg-white/80 backdrop-blur-xl border rounded-3xl shadow-2xl p-10 transition-all duration-300">
          <!-- LOGIN FORM -->
          <div id="login-form">
            <h3 class="text-3xl font-bold text-center mb-6">Masuk ke Akun</h3>
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
              @csrf
              <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2">
                  <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600">
                  Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline">Lupa?</a>
              </div>
              <button type="submit"
                      class="w-full py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 active:scale-[0.98] transition">
                Masuk
              </button>
              <p class="text-center text-sm text-gray-600">Belum punya akun?
                <button type="button" onclick="toggleAuth()" class="font-medium text-indigo-600 hover:underline">Daftar</button>
              </p>
            </form>
          </div>

          <!-- REGISTER FORM -->
          <div id="register-form" class="hidden">
            <h3 class="text-3xl font-bold text-center mb-6">Buat Akun Baru</h3>
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
              @csrf
              <div>
                <label for="name" class="block text-sm font-medium">Nama Lengkap</label>
                <input id="name" name="name" type="text" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div>
                <label for="email_reg" class="block text-sm font-medium">Email</label>
                <input id="email_reg" name="email" type="email" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div>
                <label for="password_reg" class="block text-sm font-medium">Password</label>
                <input id="password_reg" name="password" type="password" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div>
                <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
              </div>
              <div>
                <label for="role" class="block text-sm font-medium">Daftar sebagai</label>
                <select id="role" name="role" required
                        class="mt-1 w-full rounded-xl border px-4 py-3 bg-gray-50 focus:ring-2 focus:ring-indigo-600">
                  <option value="penyewa">Penyewa</option>
                  <option value="pemilik">Pemilik</option>
                </select>
              </div>
              <button type="submit"
                      class="w-full py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 active:scale-[0.98] transition">
                Daftar
              </button>
              <p class="text-center text-sm text-gray-600">Sudah punya akun?
                <button type="button" onclick="toggleAuth()" class="font-medium text-indigo-600 hover:underline">Masuk</button>
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WAVE Divider -->
  <div class="w-full overflow-hidden leading-[0] rotate-180">
    <svg class="w-full h-12" viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path d="M985,83.8C906.2,53,823.4,22.1,739.8,25.2c-83.6,3.1-165.4,41.2-248.6,58.9C407.9,101.9,325,99,242.2,83.8C161,68.8,80,42.9,0,0v120h1200V0C1119.5,43,1040,114.7,985,83.8z" fill="#f9fafb"></path>
    </svg>
  </div>

  <script>
    function toggleAuth() {
      document.getElementById('login-form').classList.toggle('hidden');
      document.getElementById('register-form').classList.toggle('hidden');
    }
  </script>

</body>
</html>
