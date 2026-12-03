# waris.in — Platform Sharing & Tukar Barang Kampus

Platform web berbasis **Laravel 13**, **Tailwind CSS**, **Alpine.js**, dan **MySQL** untuk memudahkan mahasiswa dalam satu kampus saling membagikan gratis, menjual dengan harga pas, atau menukar (barter) perlengkapan kuliah yang sudah tidak terpakai — mulai dari buku ajar, modul, alat praktikum, hingga perlengkapan kos — dengan transaksi COD langsung di lingkungan kampus.

---

## Fitur Utama

### 1. Tiga Mode Transaksi Mahasiswa
* **Gratis (`gratis`)** — Membagikan barang kuliah secara cuma-cuma kepada teman kampus yang membutuhkan (`price = null`).
* **Harga Pas (`harga_pas`)** — Menjual barang dengan harga pasti tanpa sistem tawar-menawar di platform (`price > 0`, bayar langsung saat COD).
* **Barter (`barter`)** — Menukar barang dengan spesifikasi barang penukar yang diinginkan pemilik (`barter_request`).

### 2. Alur Klaim & Atomic Auto-Lock
* Mahasiswa dapat mengajukan klaim atau tawaran barter pada barang berstatus `available` milik mahasiswa lain.
* Saat pemilik menyetujui (**Approve**) salah satu pengajuan, sistem mengeksekusi transaksi database atomik (`DB::transaction()` + `Item::lockForUpdate()`):
  1. Status barang dikunci menjadi `locked`.
  2. Pengajuan terpilih diubah menjadi `approved`.
  3. Seluruh pengajuan `pending` lainnya untuk barang yang sama otomatis berubah menjadi `rejected`.
* Kontak WhatsApp kedua pihak baru terbuka setelah pengajuan disetujui (`approved`) untuk koordinasi COD di kampus.

### 3. Katalog Multi-Filter & Dashboard Interaktif
* Pencarian kata kunci (`title`, `description`, `barter_request`, `category`) serta filter berdasarkan **Mode**, **Kategori**, **Kondisi**, **Fakultas**, status **Tersedia Saja**, dan pengurutan harga/terbaru.
* Live preview kartu katalog saat memasang barang (`items/create`), lengkap dengan unggah hingga 3 foto (maksimal 2 MB/foto).
* Antarmuka responsif untuk desktop, tablet, dan perangkat mobile menggunakan CSS design tokens terpusat (`--waris-*`).

### 4. Autentikasi Kampus & Portal Moderasi Admin
* Registrasi khusus mahasiswa (NIM, Fakultas, Program Studi, Semester, Email pribadi) dan login fleksibel menggunakan **Email atau NIM**.
* Middleware `EnsureNotSuspended` otomatis mengeluarkan dan memblokir akun berstatus `suspended`, serta `Item::scopeFromActiveUsers()` menyembunyikan barang milik akun yang ditangguhkan dari Beranda dan Katalog.
* Portal Admin (`/admin`) dengan middleware `EnsureAdmin` untuk memantau statistik, menghapus paksa listing pelanggar, serta menangguhkan/mengaktifkan akun mahasiswa.
* Manajemen 3 akun admin melalui `config/waris.php`, `.env`, dan `AdminSeeder`.

---

## Tech Stack

| Lapisan | Teknologi | Versi (sesuai `composer.json` & `package.json`) |
| :--- | :--- | :--- |
| **Backend & Framework** | PHP, Laravel Framework | PHP `^8.3`, Laravel `^13.17` |
| **Auth Scaffolding** | Laravel Breeze, Socialite *(terpasang)* | Breeze `^2.4`, Socialite `^5.33` |
| **Frontend & Styling** | Blade Templates, Tailwind CSS, `@tailwindcss/forms`, `@tailwindcss/vite`, Alpine.js | Tailwind `^3.1.0` / Vite plugin `^4.0.0`, Alpine.js `^3.4.2` |
| **Asset Bundler** | Vite, `laravel-vite-plugin` | Vite `^8.0.0`, Plugin `^3.1` |
| **Database** | MySQL 8 / MariaDB *(produksi & lokal)*, SQLite `:memory:` *(testing)* | — |
| **Testing & Code Quality** | PHPUnit, Laravel Pint, Mockery | PHPUnit `^12.5.12`, Pint `^1.27` |

---

## Prasyarat Sistem

* **PHP `>= 8.3`** beserta ekstensi standar Laravel (`pdo_mysql` / `pdo_sqlite`, `mbstring`, `openssl`, `xml`, `ctype`, `curl`, `zip`, `bcmath`, `fileinfo`, `gd`).
* **Composer `2.x`**
* **Node.js `>= 20 LTS`** & **npm**
* **MySQL `8.x`** / **MariaDB** (atau Laragon di Windows)

---

## Instalasi & Menjalankan Secara Lokal

1. **Clone repositori & masuk ke direktori proyek**
   ```bash
   git clone <url-repositori> waris_in
   cd waris_in
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi penting di `.env`:
   * Database MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=waris_in`, `DB_USERNAME=root`, `DB_PASSWORD=...`)
   * Lokalisasi (`APP_NAME="waris.in"`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `APP_URL=http://localhost:8000`)
   * Kredensial 3 akun admin (`ADMIN_1_EMAIL` / `ADMIN_1_PASSWORD` s.d. `ADMIN_3_EMAIL` / `ADMIN_3_PASSWORD`)

4. **Jalankan migrasi, seeder, dan storage link**
   * Untuk lingkungan **pengembangan / demo lokal** (berisi 3 akun admin + akun mahasiswa & barang contoh):
     ```bash
     php artisan migrate:fresh --seed
     ```
   * Untuk lingkungan **bersih / produksi** (hanya membuat 3 akun admin dari `.env` tanpa data dummy):
     ```bash
     php artisan migrate --force
     php artisan db:seed --class=AdminSeeder --force
     ```
   * Buat symlink publik untuk foto barang yang diunggah:
     ```bash
     php artisan storage:link
     ```

5. **Build asset frontend & jalankan aplikasi**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi di `http://localhost:8000` (atau `http://waris_in.test` jika menggunakan virtual host Laragon). Untuk mode development Vite hot-reload, gunakan `npm run dev` di terminal terpisah.

---

## Pengujian & Linting

* **Menjalankan seluruh test suite (PHPUnit dengan SQLite `:memory:` sesuai `phpunit.xml`):**
  ```bash
  php artisan test
  ```
* **Cek format kode PHP (Laravel Pint):**
  ```bash
  ./vendor/bin/pint --test
  ```
* **Verifikasi kompilasi template Blade:**
  ```bash
  php artisan view:cache
  php artisan view:clear
  ```

---

## Struktur Ringkas Direktori

```text
waris_in/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # HomeController, ItemController, ClaimController, AdminController, ProfileController, Auth/*
│   │   ├── Middleware/          # EnsureAdmin, EnsureNotSuspended
│   │   └── Requests/            # LoginRequest, ProfileUpdateRequest
│   ├── Models/                  # User, Item, ItemImage, Claim, Rating, Report
│   ├── Providers/               # AppServiceProvider
│   └── View/Components/         # AppLayout, GuestLayout
├── bootstrap/                   # Konfigurasi middleware & provider Laravel 13 (app.php, providers.php)
├── config/                      # Konfigurasi Laravel + waris.php (konfigurasi 3 admin)
├── database/
│   ├── factories/               # UserFactory
│   ├── migrations/              # 9 file migrasi skema basis data
│   └── seeders/                 # AdminSeeder & DatabaseSeeder
├── docs/                        # Dokumentasi lengkap proyek (arsitektur, source code, deployment, PRD, sprint)
├── public/                      # Entrypoint publik, manifest PWA, logo & ilustrasi SVG, symlink storage
├── resources/
│   ├── css/                     # Variabel tema --waris-* (Single Source of Truth)
│   ├── js/                      # Inisialisasi Alpine.js
│   └── views/                   # Template Blade (admin, auth, claims, components, items, layouts, profile, dashboard)
├── routes/                      # web.php & auth.php
└── tests/                       # Feature & Unit tests PHPUnit
```

---

## Navigasi Dokumentasi Lengkap

Seluruh dokumentasi teknis dan produk tersedia di folder [`docs/`](./docs/README.md):

| Dokumen | Isi Utama | Tautan |
| :--- | :--- | :--- |
| **Pusat Dokumentasi (Index)** | Ringkasan proyek, tim, peran aktor, dan panduan navigasi seluruh dokumen | [`docs/README.md`](./docs/README.md) |
| **Arsitektur & Skema Sistem** | Arsitektur aplikasi, ERD & skema database, mekanisme Atomic Lock, keamanan, dan design system | [`docs/ARCHITECTURE.md`](./docs/ARCHITECTURE.md) |
| **Referensi Source Code & Struktur** | Pohon file lengkap, daftar seluruh route, spesifikasi model/controller/middleware/view, dan test suite | [`docs/SOURCE_CODE.md`](./docs/SOURCE_CODE.md) |
| **Konfigurasi & Panduan Deploy AWS EC2** | Environment variables, manajemen akun admin seeder, dan runbook deploy produksi di AWS EC2 Free Tier | [`docs/DEPLOYMENT.md`](./docs/DEPLOYMENT.md) |
| **Product Requirement Document** | Spesifikasi kebutuhan awal & batasan MVP (FR-01 s.d. FR-11) | [`docs/PRD.md`](./docs/PRD.md) |
| **Technical Implementation Plan** | Rencana implementasi teknis awal sebelum pengembangan | [`docs/IMPLEMENTATION_PLAN.md`](./docs/IMPLEMENTATION_PLAN.md) |
| **Sprint Roadmap & Checklist** | Pembagian RACI tim dan riwayat progres 3 Sprint (Task 1 s.d. 12) | [`docs/SPRINT.md`](./docs/SPRINT.md) |

---

## Lisensi

Proyek ini dikembangkan berbasis framework Laravel yang dirilis di bawah lisensi [MIT License](https://opensource.org/licenses/MIT).
