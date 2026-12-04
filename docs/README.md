# waris.in — Pusat Dokumentasi Resmi Proyek

Selamat datang di pusat dokumentasi **waris.in** (*Platform Sharing & Tukar Barang Kampus*). Aplikasi web ini dibangun menggunakan **Laravel 13**, **Tailwind CSS**, **Alpine.js**, dan **MySQL** untuk memfasilitasi mahasiswa saling berbagi gratis, menjual dengan harga pas, maupun menukar (barter) barang perkuliahan secara langsung (COD) di area kampus.

Dokumen di dalam direktori `docs/` dibagi menjadi dua kelompok utama: **Dokumentasi Teknis Final (*As-Built*)** yang mencerminkan kondisi source code aktual, serta **Dokumen Perencanaan Awal** sebagai arsip riwayat perancangan proyek.

---

## Daftar Dokumen

### 1. Dokumentasi Final (*As-Built* — Kondisi Kode Saat Ini)

| Dokumen | Cakupan Pembahasan | Tautan |
| :--- | :--- | :--- |
| **Project README (Root)** | Ringkasan produk, tech stack, prasyarat sistem, instalasi lokal cepat, dan perintah pengujian. | [`../README.md`](../README.md) |
| **Arsitektur & Desain Sistem** | Arsitektur aplikasi MVC + SSR Blade/Alpine, diagram alur transaksi & ERD database, rincian seluruh tabel migrasi, engine *Atomic Auto-Lock*, desain keamanan/isolasi data, serta sistem token CSS `--waris-*`. | [`./ARCHITECTURE.md`](./ARCHITECTURE.md) |
| **Referensi Source Code & Struktur Proyek** | Pohon direktori lengkap seluruh kode, daftar lengkap route (`web.php` & `auth.php`), spesifikasi method pada setiap Controller, Model, Middleware, Form Request, Seeder, Blade Views/Components, dan Test Suite. | [`./SOURCE_CODE.md`](./SOURCE_CODE.md) |
| **Konfigurasi, Environment & Deployment AWS EC2** | Panduan PDF lengkap (siap cetak) berisi referensi `.env`, `AdminSeeder`, dan langkah deploy step-by-step ke **AWS EC2 Free Tier** (Ubuntu 24.04 + Nginx + PHP 8.3-FPM + MySQL 8 + Domain & SSL). | [`./DEPLOYMENT.pdf`](./DEPLOYMENT.pdf) |

### 2. Dokumen Perencanaan Awal (Arsip Pengembangan)

| Dokumen | Deskripsi | Tautan |
| :--- | :--- | :--- |
| **Product Requirement Document (PRD)** | Spesifikasi awal platform, 2 aktor (Mahasiswa & Admin), 11 kebutuhan fungsional (`FR-01` s.d. `FR-11`), serta batasan MVP. | [`./PRD.md`](./PRD.md) |
| **Technical Implementation Plan** | Rencana implementasi teknis per task sebelum pengembangan berjalan. *(Catatan: beberapa nama komponen rancangan awal seperti `ItemPolicy` pada implementasi final disederhanakan ke proteksi langsung di Controller & Middleware, selengkapnya lihat `SOURCE_CODE.md`)*. | [`./IMPLEMENTATION_PLAN.md`](./IMPLEMENTATION_PLAN.md) |
| **Sprint Roadmap & Work Breakdown** | Roadmap 3 Sprint, pembagian RACI tim pengembang, dan daftar checklist Task 1 s.d. 12. | [`./SPRINT.md`](./SPRINT.md) |

---

## Ringkasan Aktor & Alur Bisnis Utama

Sistem memiliki **2 aktor** dengan pemisahan hak akses berbasis kolom `users.role` (`mahasiswa` | `admin`):

1. **Mahasiswa (`role = mahasiswa`)**
   * Mendaftar dengan email pribadi + data akademik kampus (`nim`, `study_program`, `semester`, serta opsional `faculty`).
   * Masuk (*login*) menggunakan **Email atau NIM**.
   * Berperan ganda sebagai pemilik barang sekaligus peminat barang mahasiswa lain:
     * **Pasang Barang (`/pasang-barang`)**: Memilih mode `gratis`, `harga_pas`, atau `barter`, mengunggah maksimal 3 foto (maks 2 MB/file), dan menentukan rencana lokasi/waktu COD serta kontak.
     * **Jelajahi & Ajukan Klaim (`/jelajahi`, `/barang/{item}`)**: Mencari dan memfilter barang aktif, lalu mengirim pengajuan klaim atau deskripsi barang barter.
     * **Persetujuan Atomik (`/pengajuan-masuk`)**: Memilih satu pengajuan untuk disetujui; barang otomatis berstatus `locked`, pengajuan lain berstatus `pending` otomatis menjadi `rejected`, dan kontak WhatsApp kedua pihak terbuka di `/pengajuan-masuk` serta `/pengajuan-saya`.
     * **Manajemen Barang & Profil (`/barang-saya`, `/profile`)**: Mengedit rincian/foto barang selama masih `available`, menghapus barang (baik `available` maupun `locked`), memperbarui profil/password, atau menghapus akun beserta file foto terkait.

2. **Admin Kampus (`role = admin`)**
   * Tidak dibuat melalui halaman registrasi publik; seluruh akun admin didefinisikan melalui konfigurasi `config/waris.php` + `.env` (`ADMIN_1_*` s.d. `ADMIN_3_*`) dan disinkronkan melalui `AdminSeeder`.
   * Memiliki seluruh akses navigasi biasa ditambah akses khusus **Portal Moderasi Admin (`/admin`)** yang diproteksi middleware `admin` (`EnsureAdmin`).
   * Dapat menghapus paksa listing pelanggar aturan (`DELETE /admin/barang/{item}`) dan menangguhkan (`suspend`) atau memulihkan (`activate`) akun mahasiswa beserta alasannya.

---

## Tim Pengembang

| Anggota Tim | Mapping Peran Acuan | Posisi & Peran Utama | Fokus Tanggung Jawab |
| :--- | :--- | :--- | :--- |
| **Fajar Maulana** | *Revan* | **Lead Project & Backend Engineer** | Skema database & migrasi, core controllers, logika approval & auto-lock atomik, middleware auth/admin/suspend, serta seeder. |
| **Arsha** | *Aufa* | **Full-Stack & Frontend UI Engineer** | Blade views & reusable components, desain CSS token `--waris-*`, formulir bersyarat Alpine.js, galeri foto, serta tata letak responsif mobile-desktop. |
| **Gebrian** | *Egi* | **Project Manager & QA Engineer** | Pelacakan sprint, penyusunan test case PHPUnit, verifikasi end-to-end, seeder demo realistis, dan dokumentasi rilis. |

---

## Konvensi Pengembangan Repositori

1. **Jangan commit data sensitif maupun artefak build lokal:** File `.env`, `/vendor`, `/node_modules`, `/public/build`, dan `/public/storage` tercantum di `.gitignore`. Pastikan file `.env` produksi dibuat terpisah di server.
2. **Pilihan Seeder Produksi:** `DatabaseSeeder.php` sudah disiapkan bersih tanpa listing barang dummy (hanya memanggil `AdminSeeder` untuk 3 akun admin + `TestUserSeeder` untuk 2 akun mahasiswa testing). Jika di produksi tidak memerlukan 2 akun testing mahasiswa, jalankan `php artisan db:seed --class=AdminSeeder --force`.
3. **Verifikasi Sebelum Rilis:** Setiap perubahan logika wajib disertai pengecekan `php artisan test`, `php artisan view:cache && php artisan view:clear`, serta `npm run build`.
