<x-guest-layout>
    <div class="w-full max-w-md bg-waris-surface rounded-2xl sm:rounded-3xl shadow-lg border border-waris-border p-5 sm:p-8 space-y-5">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo-symbol.svg') }}" alt="waris.in logo" class="w-7 h-7 object-contain">
            <span class="text-lg font-bold tracking-tight text-waris-text">waris<span class="text-waris-primary">.in</span></span>
        </div>

        <div class="text-xs sm:text-sm text-waris-muted leading-relaxed">
            Terima kasih sudah bergabung! Sebelum mulai menggunakan akun, silakan verifikasi email kamu melalui tautan yang baru kami kirimkan. Jika belum masuk, kamu bisa meminta tautan ulang di bawah ini.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="font-medium text-xs sm:text-sm text-waris-primary-muted">
                Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div>
                    <x-primary-button>
                        Kirim Ulang Email Verifikasi
                    </x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="underline text-xs sm:text-sm text-waris-muted hover:text-waris-text rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-waris-primary cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
