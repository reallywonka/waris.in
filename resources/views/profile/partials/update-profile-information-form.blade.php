<section>
    <header>
        <h2 class="text-lg font-medium text-waris-text">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-waris-muted">
            Perbarui nama, email, dan data akademik akun kamu.
        </p>
        @if ($user->nim)
            <p class="mt-2 inline-flex items-center text-xs font-semibold text-waris-primary bg-waris-primary-soft px-2.5 py-1 rounded-lg border border-waris-primary-border">
                NIM Terdaftar: {{ $user->nim }}
            </p>
        @endif
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-waris-text">
                        Alamat email kamu belum terverifikasi.

                        <button form="send-verification" class="underline text-sm text-waris-muted hover:text-waris-text rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-waris-primary">
                            Klik di sini untuk mengirim ulang tautan verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-waris-primary-muted">
                            Tautan verifikasi baru telah dikirim ke alamat email kamu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if (! $user->isAdmin())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="faculty" value="Fakultas" />
                    <select id="faculty" name="faculty"
                            class="mt-1 block w-full text-sm rounded-xl border-waris-border focus:border-waris-primary focus:ring-waris-primary bg-waris-surface text-waris-text shadow-2xs">
                        <option value="">Pilih Fakultas</option>
                        @foreach (($faculties ?? \App\Models\User::FACULTIES) as $fac)
                            <option value="{{ $fac }}" {{ old('faculty', $user->faculty) === $fac ? 'selected' : '' }}>{{ $fac }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('faculty')" />
                </div>

                <div>
                    <x-input-label for="study_program" value="Program Studi" />
                    <x-text-input id="study_program" name="study_program" type="text" class="mt-1 block w-full" :value="old('study_program', $user->study_program)" placeholder="Contoh: Teknik Informatika" />
                    <x-input-error class="mt-2" :messages="$errors->get('study_program')" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="semester" value="Semester" />
                    <select id="semester" name="semester"
                            class="mt-1 block w-full text-sm rounded-xl border-waris-border focus:border-waris-primary focus:ring-waris-primary bg-waris-surface text-waris-text shadow-2xs">
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ (int) old('semester', $user->semester ?? 1) === $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                        @endfor
                        <option value="9" {{ (int) old('semester', $user->semester ?? 1) >= 9 ? 'selected' : '' }}>Semester 8+</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('semester')" />
                </div>

                <div>
                    <x-input-label for="batch" value="Angkatan" />
                    <x-text-input id="batch" name="batch" type="text" class="mt-1 block w-full" :value="old('batch', $user->batch)" placeholder="Contoh: 2023" />
                    <x-input-error class="mt-2" :messages="$errors->get('batch')" />
                </div>

                <div>
                    <x-input-label for="phone" value="Nomor WhatsApp" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" placeholder="0812xxxx" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                </div>
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-waris-muted"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
