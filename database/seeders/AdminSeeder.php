<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Buat atau perbarui akun admin bawaan platform dari config/waris.php (.env).
     */
    public function run(): void
    {
        // Hapus akun admin demo lama dengan password default yang lemah
        User::where('email', 'admin@waris.in')
            ->where('role', 'admin')
            ->delete();

        $admins = config('waris.admins', []);

        foreach ($admins as $index => $admin) {
            $slot = $index + 1;
            $password = $admin['password'] ?? null;

            if (empty($password) || $password === 'password') {
                $password = Str::password(16, true, true, true, false);
                $this->command?->warn("ADMIN_{$slot}_PASSWORD belum diisi atau masih 'password'. Menggunakan password acak sementara untuk {$admin['email']}: {$password}");
            }

            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'nim' => $admin['nim'],
                    'password' => Hash::make($password),
                    'role' => 'admin',
                    'status' => 'active',
                    'faculty' => $admin['faculty'] ?? 'Direktorat Kemahasiswaan',
                    'study_program' => $admin['study_program'] ?? 'Pengelola Platform',
                    'semester' => 8,
                    'batch' => 'Pengelola',
                    'phone' => $admin['phone'] ?? null,
                ]
            );
        }
    }
}
