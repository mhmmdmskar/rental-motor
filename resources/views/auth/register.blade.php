<x-guest-blank>
    <div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Decorative circles -->
            <div class="pointer-events-none absolute -top-40 -left-32 w-[520px] h-[520px]
                        bg-gradient-to-tr from-blue-200/40 to-purple-200/40 dark:from-blue-900/20 dark:to-purple-900/20
                        rounded-full blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-32 w-[640px] h-[640px]
                        bg-gradient-to-br from-blue-200/40 to-purple-200/40 dark:from-blue-900/20 dark:to-purple-900/20
                        rounded-full blur-3xl"></div>
        </div>

        <!-- Main Content -->
        <div class="relative flex min-h-screen">
            <!-- Left Side - Motorcycle Image & Text -->
            <div class="hidden lg:flex lg:w-1/2 relative items-center justify-center p-8">
                <div class="relative w-full max-w-lg">
                    <svg class="w-full h-auto drop-shadow-2xl" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M415.94 200.37C401.67 184.37 381.05 175 359.41 175H338.89L364.4 75.53C366.21 68.34 362.34 61 355 61H291C285.67 61 281 64.21 279.08 69.21L229.41 199.21C228.06 202.46 227.96 206.06 229.13 209.38C230.3 212.71 232.64 215.37 235.71 216.83L320 258.83V368H328C341.25 368 352 357.25 352 344V280L391.28 251.14C395.79 247.88 399.73 243.94 403 239.43L416 222.29V344C416 357.25 426.75 368 440 368H448V216C448 210.15 445.48 204.65 441.19 200.75L415.94 200.37Z" fill="#4F46E5"/>
                        <path d="M160 368H168V216C168 202.75 157.25 192 144 192H136V344C136 357.25 146.75 368 160 368Z" fill="#4F46E5"/>
                        <path d="M72 368H80C93.25 368 104 357.25 104 344V192H96C82.75 192 72 202.75 72 216V368Z" fill="#4F46E5"/>
                        <path d="M48 416C56.84 416 64 408.84 64 400V184C64 175.16 56.84 168 48 168C39.16 168 32 175.16 32 184V400C32 408.84 39.16 416 48 416Z" fill="#4F46E5"/>
                        <path d="M464 168C455.16 168 448 175.16 448 184V400C448 408.84 455.16 416 464 416C472.84 416 480 408.84 480 400V184C480 175.16 472.84 168 464 168Z" fill="#4F46E5"/>
                    </svg>
                    <div class="mt-8 text-center">
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Sewa Motor Mudah & Cepat</h2>
                        <p class="mt-4 text-gray-600 dark:text-gray-300">Nikmati perjalananmu dengan motor pilihan berkualitas</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
                <div class="w-full max-w-md">
                    <!-- Logo -->
                    <div class="mb-8 text-center">
                        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Daftar Akun</h1>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">Bergabunglah untuk mulai menyewa motor</p>
                    </div>

                    <!-- Register Form Card -->
                    <div class="backdrop-blur-xl bg-white/70 dark:bg-gray-800/50
                                border border-gray-200 dark:border-gray-700
                                rounded-3xl shadow-2xl p-8">
                        <!-- Form Content -->
                        <form method="POST" action="{{ route('register') }}" class="space-y-6">
                            @csrf
                            
                            <!-- Name -->
                            <div class="space-y-2">
                                <x-floating-input
                                    name="name"
                                    :value="old('name')"
                                    placeholder="Nama Lengkap"
                                    required
                                    autofocus
                                />
                                <x-input-error :messages="$errors->get('name')" />
                            </div>

                            <!-- Email -->
                            <div class="space-y-2">
                                <x-floating-input
                                    name="email"
                                    type="email"
                                    :value="old('email')"
                                    placeholder="Email"
                                    required
                                />
                                <x-input-error :messages="$errors->get('email')" />
                            </div>

                            <!-- Password -->
                            <div class="space-y-2">
                                <x-floating-input
                                    name="password"
                                    type="password"
                                    placeholder="Password"
                                    required
                                />
                                <x-input-error :messages="$errors->get('password')" />
                            </div>

                            <!-- Confirm Password -->
                            <div class="space-y-2">
                                <x-floating-input
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="Konfirmasi Password"
                                    required
                                />
                                <x-input-error :messages="$errors->get('password_confirmation')" />
                            </div>

                            <!-- Role Selection -->
                            <div class="space-y-2">
                                <select id="role" name="role" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600
                                        bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                                        focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                        transition duration-150 ease-in-out">
                                                          <option value="penyewa">Daftar sebagai Penyewa</option>
                                    <option value="pemilik">Daftar sebagai Pemilik Motor</option>
                                </select>
                            </div>

                            <!-- Info Text -->
                            <div class="text-sm text-center text-gray-600 dark:text-gray-400">
                                Dengan mendaftar, anda menyetujui syarat dan ketentuan serta kebijakan privasi kami.
                            </div>

                            <!-- Form Actions -->
                            <div class="flex flex-col space-y-4 sm:flex-row sm:space-y-0 sm:justify-between sm:items-center">
                                <a class="text-sm text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                    href="{{ route('login') }}">
                                    {{ __('Sudah punya akun? Masuk') }}
                                </a>

                                <x-primary-button class="w-full sm:w-auto justify-center">
                                    {{ __('Daftar Sekarang') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-blank>
