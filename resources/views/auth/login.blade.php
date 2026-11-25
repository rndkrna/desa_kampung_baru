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

    {{-- Info Kredensial Default --}}
    <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 space-y-1.5">
        <div class="flex items-center justify-between font-bold text-emerald-950">
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Akun Default Administrator
            </span>
            <button type="button" 
                    onclick="fillAdminCredentials()" 
                    class="text-[11px] bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-2 py-0.5 rounded shadow-sm transition-colors">
                Isi Otomatis
            </button>
        </div>
        <div class="grid grid-cols-2 gap-2 text-[11px] text-emerald-800 pt-1 border-t border-emerald-200/60 font-mono">
            <div><span class="text-gray-500 font-sans">Email:</span> admin@desakampungbaru.id</div>
            <div><span class="text-gray-500 font-sans">Password:</span> password</div>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" class="font-semibold text-gray-700 text-xs" />
            <x-text-input id="email" 
                          class="block mt-1 w-full text-sm rounded-xl border-gray-300 focus:border-village-primary focus:ring-village-primary" 
                          type="email" 
                          name="email" 
                          :value="old('email', 'admin@desakampungbaru.id')" 
                          required 
                          autofocus 
                          autocomplete="username" 
                          placeholder="admin@desakampungbaru.id" />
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
        function fillAdminCredentials() {
            document.getElementById('email').value = 'admin@desakampungbaru.id';
            document.getElementById('password').value = 'password';
            document.getElementById('password').focus();
        }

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
