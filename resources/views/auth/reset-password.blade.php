<x-guest-layout>
    <div class="w-full max-w-md bg-waris-surface rounded-2xl sm:rounded-3xl shadow-lg border border-waris-border p-5 sm:p-8 space-y-5">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo-symbol.svg') }}" alt="waris.in logo" class="w-7 h-7 object-contain">
            <span class="text-lg font-bold tracking-tight text-waris-text">waris<span class="text-waris-primary">.in</span></span>
        </div>

        <div>
            <h2 class="text-lg font-bold text-waris-text">Atur Ulang Kata Sandi</h2>
            <p class="mt-1 text-xs sm:text-sm text-waris-muted">
                Masukkan kata sandi baru untuk akun waris.in kamu.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" value="Kata Sandi Baru" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end pt-1">
                <x-primary-button>
                    Simpan Kata Sandi
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
