<x-guest-layout>
    <div class="w-full max-w-md bg-waris-surface rounded-2xl sm:rounded-3xl shadow-lg border border-waris-border p-5 sm:p-8 space-y-5">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo-symbol.svg') }}" alt="waris.in logo" class="w-7 h-7 object-contain">
            <span class="text-lg font-bold tracking-tight text-waris-text">waris<span class="text-waris-primary">.in</span></span>
        </div>

        <div class="text-xs sm:text-sm text-waris-muted leading-relaxed">
            Ini adalah area sensitif akun. Silakan konfirmasi kata sandi kamu sebelum melanjutkan.
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <!-- Password -->
            <div>
                <x-input-label for="password" value="Kata Sandi" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end">
                <x-primary-button>
                    Konfirmasi
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
