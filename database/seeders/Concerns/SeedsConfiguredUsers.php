<?php

namespace Database\Seeders\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

trait SeedsConfiguredUsers
{
    /**
     * Buat atau perbarui akun pengguna dari konfigurasi config/waris.php (.env).
     *
     * @param  array<string, mixed>  $defaults
     */
    protected function seedConfiguredUsers(string $configKey, string $envPrefix, string $role, array $defaults): void
    {
        $accounts = config($configKey, []);

        foreach ($accounts as $index => $account) {
            $slot = $index + 1;
            $password = $account['password'] ?? null;

            if (empty($password) || $password === 'password') {
                $password = Str::password(16, true, true, true, false);
                $this->command?->warn("{$envPrefix}_{$slot}_PASSWORD belum diisi atau masih 'password'. Menggunakan password acak sementara untuk {$account['email']}: {$password}");
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'nim' => $account['nim'],
                    'password' => Hash::make($password),
                    'role' => $role,
                    'status' => 'active',
                    'faculty' => $account['faculty'] ?? ($defaults['faculty'] ?? null),
                    'study_program' => $account['study_program'] ?? ($defaults['study_program'] ?? null),
                    'semester' => $account['semester'] ?? ($defaults['semester'] ?? 1),
                    'batch' => $account['batch'] ?? ($defaults['batch'] ?? null),
                    'phone' => $account['phone'] ?? null,
                ]
            );
        }
    }
}
