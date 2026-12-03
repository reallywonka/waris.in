<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6 pb-12">
        <!-- Header Halaman -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-waris-border">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-waris-text tracking-tight">
                    Pengaturan Profil
                </h1>
                <p class="text-xs sm:text-sm text-waris-subtle mt-1">
                    Kelola informasi akun, data akademik kampus, dan kata sandi kamu.
                </p>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl border border-waris-border bg-waris-surface hover:bg-waris-surface-hover text-xs font-bold text-waris-text-secondary transition-colors shadow-2xs">
                <x-icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Kembali</span>
            </a>
        </div>

        <div class="p-4 sm:p-8 bg-waris-surface border border-waris-border shadow-2xs rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-waris-surface border border-waris-border shadow-2xs rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-waris-surface border border-waris-border shadow-2xs rounded-2xl sm:rounded-3xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
