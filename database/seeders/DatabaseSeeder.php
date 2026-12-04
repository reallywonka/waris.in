<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed basis data aplikasi secara bersih:
     * hanya 3 akun Admin dan 2 akun Mahasiswa bawaan untuk testing, tanpa listing barang dummy.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            TestUserSeeder::class,
        ]);
    }
}
