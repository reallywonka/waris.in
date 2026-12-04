<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Akun Admin Bawaan Platform
    |--------------------------------------------------------------------------
    |
    | Password dibaca dari .env agar kredensial asli tidak ikut masuk ke Git.
    |
    */
    'admins' => [
        [
            'name' => 'Admin Utama',
            'nim' => 'ADMIN001',
            'email' => env('ADMIN_1_EMAIL', 'admin1@waris.in'),
            'password' => env('ADMIN_1_PASSWORD'),
            'faculty' => 'Direktorat Kemahasiswaan',
            'study_program' => 'Pengelola Platform',
            'phone' => '081100001101',
        ],
        [
            'name' => 'Admin Moderasi 1',
            'nim' => 'ADMIN002',
            'email' => env('ADMIN_2_EMAIL', 'admin2@waris.in'),
            'password' => env('ADMIN_2_PASSWORD'),
            'faculty' => 'Direktorat Kemahasiswaan',
            'study_program' => 'Moderasi Katalog',
            'phone' => '081100001102',
        ],
        [
            'name' => 'Admin Moderasi 2',
            'nim' => 'ADMIN003',
            'email' => env('ADMIN_3_EMAIL', 'admin3@waris.in'),
            'password' => env('ADMIN_3_PASSWORD'),
            'faculty' => 'Direktorat Kemahasiswaan',
            'study_program' => 'Moderasi Komunitas',
            'phone' => '081100001103',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Akun Mahasiswa Bawaan untuk Testing (2 Akun)
    |--------------------------------------------------------------------------
    |
    | Dipakai untuk menguji alur end-to-end (Pasang Barang <-> Klaim/Approve).
    | Password dibaca dari .env agar tidak hardcode di repositori.
    |
    */
    'test_users' => [
        [
            'name' => 'Mahasiswa Testing 1',
            'nim' => '24010001',
            'email' => env('TEST_USER_1_EMAIL', 'user1@waris.in'),
            'password' => env('TEST_USER_1_PASSWORD'),
            'faculty' => 'Fasilkom',
            'study_program' => 'Teknik Informatika',
            'semester' => 5,
            'batch' => '2024',
            'phone' => '081200001101',
        ],
        [
            'name' => 'Mahasiswa Testing 2',
            'nim' => '24010002',
            'email' => env('TEST_USER_2_EMAIL', 'user2@waris.in'),
            'password' => env('TEST_USER_2_PASSWORD'),
            'faculty' => 'Farmasi',
            'study_program' => 'Farmasi Klinis',
            'semester' => 5,
            'batch' => '2024',
            'phone' => '081200001102',
        ],
    ],
];
