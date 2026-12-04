<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Concerns\SeedsConfiguredUsers;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    use SeedsConfiguredUsers;

    /**
     * Buat atau perbarui akun admin bawaan platform dari config/waris.php (.env).
     */
    public function run(): void
    {
        // Hapus akun admin demo lama dengan password default yang lemah
        User::where('email', 'admin@waris.in')
            ->where('role', 'admin')
            ->delete();

        $this->seedConfiguredUsers('waris.admins', 'ADMIN', 'admin', [
            'faculty' => 'Direktorat Kemahasiswaan',
            'study_program' => 'Pengelola Platform',
            'semester' => 8,
            'batch' => 'Pengelola',
        ]);
    }
}
