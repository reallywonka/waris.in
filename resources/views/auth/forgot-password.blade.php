<x-guest-layout>
    <div class="w-full max-w-md bg-waris-surface rounded-2xl sm:rounded-3xl shadow-lg border border-waris-border p-5 sm:p-8 space-y-5">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo-symbol.svg') }}" alt="waris.in logo" class="w-7 h-7 object-contain">
            <span class="text-lg font-bold tracking-tight text-waris-text">waris<span class="text-waris-primary">.in</span></span>
        </div>

        <div>
            <h2 class="text-lg font-bold text-waris-text">Lupa Kata Sandi?</h2>
            <p class="mt-1 text-xs sm:text-sm text-waris-muted leading-relaxed">
                Tidak masalah. Masukkan alamat email yang terdaftar di akunmu, lalu kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="text-xs" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" value="Email Terdaftar" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@gmail.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-waris-subtle hover:text-waris-primary transition-colors">
                    &larr; Kembali ke Masuk
                </a>
                <x-primary-button>
                    Kirim Tautan Reset
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
