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
];
