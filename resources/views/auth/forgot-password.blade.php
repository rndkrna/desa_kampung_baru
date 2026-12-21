<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Lupa kata sandi? Masukkan <strong>Email</strong>, <strong>Secret Key</strong> admin, dan kata sandi baru Anda untuk langsung memperbarui kata sandi tanpa mengirim email.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Secret Key -->
        <div>
            <x-input-label for="secret_key" value="Secret Key" />
            <x-text-input id="secret_key" class="block mt-1 w-full" type="password" name="secret_key" required autocomplete="off" />
            <x-input-error :messages="$errors->get('secret_key')" class="mt-2" />
        </div>

        <!-- New Password -->
        <div>
            <x-input-label for="password" value="Kata Sandi Baru" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm New Password -->
        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                Kembali ke Login
            </a>
            <x-primary-button>
                Ubah Kata Sandi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
