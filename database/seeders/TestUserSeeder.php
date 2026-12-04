<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsConfiguredUsers;
use Illuminate\Database\Seeder;

class TestUserSeeder extends Seeder
{
    use SeedsConfiguredUsers;

    /**
     * Buat atau perbarui 2 akun mahasiswa bawaan untuk pengujian dari config/waris.php (.env).
     */
    public function run(): void
    {
        $this->seedConfiguredUsers('waris.test_users', 'TEST_USER', 'mahasiswa', [
            'faculty' => 'Fasilkom',
            'study_program' => 'Teknik Informatika',
            'semester' => 5,
            'batch' => '2024',
        ]);
    }
}
