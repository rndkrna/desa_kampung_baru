<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="font-heading font-extrabold text-xl text-village-primary">
            Masuk Portal Administrasi
        </h1>
        <p class="text-xs text-gray-500 mt-1">
            Pemerintah Desa Kampung Baru — Kab. Aceh Singkil
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" class="font-semibold text-gray-700 text-xs" />
            <x-text-input id="email" 
                          class="block mt-1 w-full text-sm rounded-xl border-gray-300 focus:border-village-primary focus:ring-village-primary" 
                          type="email" 
                          name="email" 
                          :value="old('email')" 
                          required 
                          autofocus 
                          autocomplete="username" 
                          placeholder="nama@desakampungbaru.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-medium text-red-600" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata Sandi (Password)" class="font-semibold text-gray-700 text-xs" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-village-primary hover:text-village-secondary font-medium transition-colors" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <div class="relative mt-1">
                <x-text-input id="password" 
                              class="block w-full text-sm rounded-xl border-gray-300 focus:border-village-primary focus:ring-village-primary pr-10"
                              type="password"
                              name="password"
                              required 
                              autocomplete="current-password" 
                              placeholder="Masukkan kata sandi Anda" />
                <button type="button" 
                        onclick="togglePasswordVisibility()" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 text-xs"
                        aria-label="Tampilkan / Sembunyikan Password">
                    <span id="pwdToggleIcon">👁️</span>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-medium text-red-600" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-village-primary shadow-sm focus:ring-village-primary" name="remember">
                <span class="ms-2 text-xs text-gray-600">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col gap-3">
            <button type="submit" 
                    class="w-full inline-flex items-center justify-center py-2.5 px-4 bg-village-primary hover:bg-village-secondary text-white font-bold text-sm rounded-xl shadow transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-village-primary">
                Masuk ke Dasbor
            </button>

            <a href="{{ url('/') }}" class="text-center text-xs text-gray-500 hover:text-village-primary font-medium transition-colors">
                &larr; Kembali ke Beranda Desa
            </a>
        </div>
    </form>

    <script>
        function togglePasswordVisibility() {
            const pwd = document.getElementById('password');
            if (pwd.type === 'password') {
                pwd.type = 'text';
            } else {
                pwd.type = 'password';
            }
        }
    </script>
</x-guest-layout>
