# Referensi Source Code & Struktur Proyek — waris.in

Dokumen ini memetakan seluruh struktur direktori, rute HTTP, kelas backend (Controllers, Models, Middleware, Requests, Providers, Seeders), template frontend (Layouts, Views, Components, CSS/JS), aset publik, serta suite pengujian pada versi final **waris.in**.

---

## 1. Pohon Struktur Proyek Lengkap

```text
waris_in/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php   # Login (create/store) & Logout (destroy)
│   │   │   │   ├── ConfirmablePasswordController.php    # Konfirmasi password aksi sensitif
│   │   │   │   ├── EmailVerificationNotificationController.php
│   │   │   │   ├── EmailVerificationPromptController.php
│   │   │   │   ├── NewPasswordController.php            # Form & eksekusi reset password
│   │   │   │   ├── PasswordController.php               # Update password dari halaman profil
│   │   │   │   ├── PasswordResetLinkController.php      # Request kirim link reset password
│   │   │   │   ├── RegisteredUserController.php         # Registrasi mahasiswa (NIM, Prodi, Smt, Fakultas)
│   │   │   │   └── VerifyEmailController.php
│   │   │   ├── AdminController.php                      # Portal moderasi admin (FR-10 & FR-11)
│   │   │   ├── ClaimController.php                      # Klaim, daftar pengajuan, atomic approve & reject
│   │   │   ├── Controller.php                           # Base abstract controller
│   │   │   ├── HomeController.php                       # Beranda utama & tracking ringkas barang user
│   │   │   ├── ItemController.php                       # Katalog, detail, pasang, barang saya, edit, hapus
│   │   │   └── ProfileController.php                    # Edit profil mahasiswa & hapus akun + cleanup foto
│   │   ├── Middleware/
│   │   │   ├── EnsureAdmin.php                          # Guard akses role === 'admin'
│   │   │   └── EnsureNotSuspended.php                   # Global web middleware blokir akun suspended
│   │   └── Requests/
│   │       ├── Auth/LoginRequest.php                    # Validasi login Email/NIM, status suspended & throttle
│   │       └── ProfileUpdateRequest.php                 # Validasi update nama, email & profil akademik
│   ├── Models/
│   │   ├── Claim.php                                    # Model pengajuan klaim/barter
│   │   ├── Item.php                                     # Model listing barang + CATEGORIES, CONDITIONS, scopes
│   │   ├── ItemImage.php                                # Model foto barang + accessor url
│   │   ├── Rating.php                                   # Model rating pasca-transaksi (skema siap pakai)
│   │   ├── Report.php                                   # Model laporan pelanggaran (skema siap pakai)
│   │   └── User.php                                     # Model pengguna + FACULTIES, relasi & helpers
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── View/
│       └── Components/
│           ├── AppLayout.php                            # Kelas komponen <x-app-layout>
│           └── GuestLayout.php                          # Kelas komponen <x-guest-layout>
├── bootstrap/
│   ├── app.php                                          # Konfigurasi routing, /up healthcheck & alias middleware
│   └── providers.php                                    # Registrasi AppServiceProvider
├── config/
│   ├── app.php, auth.php, cache.php, database.php       # Konfigurasi standar Laravel 13
│   ├── filesystems.php, logging.php, mail.php           # Disk local/public/s3, log & mail
│   ├── queue.php, services.php, session.php
│   └── waris.php                                        # Konfigurasi 3 admin & 2 akun testing mahasiswa dari .env
├── database/
│   ├── factories/UserFactory.php                        # Factory user untuk pengujian
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_11_19_154859_create_items_table.php
│   │   ├── 2026_11_19_154900_create_item_images_table.php
│   │   ├── 2026_11_19_154901_create_claims_table.php
│   │   ├── 2026_11_19_154903_create_ratings_table.php
│   │   ├── 2026_11_19_154904_create_reports_table.php
│   │   └── 2026_11_22_180800_add_study_program_and_semester_to_users_table.php
│   └── seeders/
│       ├── Concerns/SeedsConfiguredUsers.php            # Trait helper seeding akun dari config/waris.php
│       ├── AdminSeeder.php                              # Seeder 3 akun admin aman berbasis .env
│       ├── TestUserSeeder.php                           # Seeder 2 akun mahasiswa testing bawaan berbasis .env
│       └── DatabaseSeeder.php                           # Seeder bersih (AdminSeeder + TestUserSeeder, tanpa dummy)
├── docs/                                                # Dokumentasi proyek (PRD, Architecture, Source Code, Deploy)
├── public/
│   ├── images/
│   │   ├── items/*.svg                                  # 14 ilustrasi SVG barang untuk data seeder
│   │   ├── placeholders/default.svg                     # Placeholder default barang tanpa foto
│   │   └── logo*.svg, letter-w_*.png                    # Aset branding waris.in
│   ├── favicon.ico, favicon.svg, apple-touch-icon.png, icon-192.png, icon-512.png, site.webmanifest
│   ├── build/                                           # Output Vite (di-ignore di Git, dibuat via npm run build)
│   └── storage/                                         # Symlink -> storage/app/public (di-ignore di Git)
├── resources/
│   ├── css/app.css                                      # Variabel CSS --waris-* & Tailwind directives
│   ├── js/app.js                                        # Setup Alpine.js & event alpine:init
│   └── views/
│       ├── admin/dashboard.blade.php                    # Portal moderasi admin (Tab Listing & Tab Pengguna)
│       ├── auth/                                        # login, register, forgot/reset/confirm-password, verify-email
│       ├── claims/                                      # incoming.blade.php & my-claims.blade.php
│       ├── components/                                  # 15 komponen Blade reusable (item-card, confirm-dialog, icon, dll.)
│       ├── items/                                       # create, edit, index, my-items, show
│       ├── layouts/                                     # app, guest, navigation, footer
│       ├── profile/                                     # edit.blade.php & 3 partials
│       └── dashboard.blade.php                          # Halaman Beranda utama
├── routes/
│   ├── auth.php                                         # Rute Breeze autentikasi & password
│   ├── console.php                                      # Rute console Artisan
│   └── web.php                                          # Rute utama platform & admin
└── tests/
    ├── TestCase.php
    ├── Feature/                                         # 12 file test fitur (Admin, Claim, E2E, Item, Profile, Auth/*)
    └── Unit/ExampleTest.php
```

---

## 2. Daftar Lengkap Routing (`routes/web.php` & `routes/auth.php`)

Seluruh rute web otomatis melewati middleware `EnsureNotSuspended` pada grup `web`.

### A. Rute Publik & Aplikasi Utama (`routes/web.php`)

| Method | URI | Name | Controller / Action | Middleware | Deskripsi |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController@index` | `web` | Halaman beranda utama |
| `GET` | `/dashboard` | `dashboard` | `HomeController@index` | `web` | Alias beranda utama |
| `GET` | `/jelajahi` | `items.index` | `ItemController@index` | `web` | Katalog barang multi-filter & sorting |
| `GET` | `/barang/{item}` | `items.show` | `ItemController@show` | `web` | Detail barang, galeri foto, & form modal klaim |
| `GET` | `/pasang-barang` | `items.create` | `ItemController@create` | `auth` | Form unggah barang baru + live preview |
| `POST` | `/pasang-barang` | `items.store` | `ItemController@store` | `auth` | Validasi & simpan listing + foto barang |
| `GET` | `/barang-saya` | `items.my` | `ItemController@myItems` | `auth` | Daftar barang milik user & ringkasan statistik |
| `GET` | `/barang/{item}/edit` | `items.edit` | `ItemController@edit` | `auth` | Form edit barang *(diblokir jika `locked`)* |
| `PUT` | `/barang/{item}` | `items.update` | `ItemController@update` | `auth` | Update data/foto barang *(diblokir jika `locked`)* |
| `DELETE` | `/barang/{item}` | `items.destroy` | `ItemController@destroy` | `auth` | Hapus barang milik user beserta file fotonya |
| `POST` | `/barang/{item}/klaim` | `claims.store` | `ClaimController@store` | `auth` | Kirim pengajuan klaim / tawaran barter |
| `GET` | `/pengajuan-masuk` | `claims.incoming` | `ClaimController@incoming` | `auth` | Daftar peminat yang masuk untuk barang milik user |
| `POST` | `/pengajuan/{claim}/setujui` | `claims.approve` | `ClaimController@approve` | `auth` | Approval atomik + auto-lock barang + reject lainnya |
| `POST` | `/pengajuan/{claim}/tolak` | `claims.reject` | `ClaimController@reject` | `auth` | Tolak pengajuan klaim tertentu |
| `GET` | `/pengajuan-saya` | `claims.my` | `ClaimController@myClaims` | `auth` | Daftar pengajuan yang pernah dikirim user |
| `GET` | `/profile` | `profile.edit` | `ProfileController@edit` | `auth` | Halaman pengaturan profil, akademik & password |
| `PATCH` | `/profile` | `profile.update` | `ProfileController@update` | `auth` | Update nama, email & profil akademik |
| `DELETE` | `/profile` | `profile.destroy` | `ProfileController@destroy` | `auth` | Hapus akun + pembersihan file foto barang |
| `GET` | `/admin` | `admin.dashboard` | `AdminController@dashboard` | `auth`, `admin` | Portal moderasi admin (tab listing & user) |
| `DELETE` | `/admin/barang/{item}` | `admin.items.destroy` | `AdminController@destroyItem` | `auth`, `admin` | Hapus paksa listing melanggar aturan (FR-10) |
| `POST` | `/admin/pengguna/{user}/suspend` | `admin.users.suspend` | `AdminController@suspendUser` | `auth`, `admin` | Tangguhkan akun mahasiswa beserta alasan (FR-11) |
| `POST` | `/admin/pengguna/{user}/activate` | `admin.users.activate` | `AdminController@activateUser` | `auth`, `admin` | Pulihkan status akun mahasiswa menjadi `active` |

*(Plus endpoint healthcheck bawaan Laravel `/up` di [`bootstrap/app.php`](../bootstrap/app.php)).*

### B. Rute Autentikasi (`routes/auth.php`)

| Method | URI | Name | Middleware | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` / `POST` | `/register` | `register` | `guest` | Registrasi mahasiswa baru |
| `GET` / `POST` | `/login` | `login` | `guest` | Login menggunakan Email atau NIM |
| `GET` / `POST` | `/forgot-password` | `password.request` / `password.email` | `guest` | Form & pengiriman tautan reset password |
| `GET` / `POST` | `/reset-password/{token}` / `/reset-password` | `password.reset` / `password.store` | `guest` | Form & simpan password baru |
| `GET` | `/verify-email` | `verification.notice` | `auth` | Prompt verifikasi email |
| `GET` | `/verify-email/{id}/{hash}` | `verification.verify` | `auth`, `signed`, `throttle:6,1` | Verifikasi email bertanda tangan |
| `POST` | `/email/verification-notification` | `verification.send` | `auth`, `throttle:6,1` | Kirim ulang email verifikasi |
| `GET` / `POST` | `/confirm-password` | `password.confirm` | `auth` | Konfirmasi password sebelum aksi sensitif |
| `PUT` | `/password` | `password.update` | `auth` | Update kata sandi dari menu profil |
| `POST` | `/logout` | `logout` | `auth` | Keluar sesi dan invalidate token |

---

## 3. Rincian Modul Backend

### A. Models (`app/Models/`)

1. **[`User.php`](../app/Models/User.php)**
   * **Konstanta:** `FACULTIES` (`Fasilkom`, `Farmasi`, `Teknik Mesin`, `Ilmu Hukum`, `Kedokteran`, `Teknik Elektro`, `Ekonomi & Bisnis`, `MIPA`, `Lainnya`).
   * **Relasi:** `items()` (`HasMany`), `claims()` (`HasMany`, FK `claimant_id`), `ratingsGiven()`, `ratingsReceived()`, `reportsSubmitted()`.
   * **Method/Accessor:** `isAdmin()`, `isSuspended()`, `getAverageRatingAttribute()`, `getTotalRatingsCountAttribute()`.
2. **[`Item.php`](../app/Models/Item.php)**
   * **Konstanta:** `CATEGORIES` (8 kategori perlengkapan kuliah) dan `CONDITIONS` (4 tingkat kondisi beserta penjelasan deskriptif).
   * **Relasi:** `user()` (`BelongsTo`), `images()` (`HasMany`), `primaryImage()` (`HasOne` where `is_primary = true`), `claims()` (`HasMany`), `reports()` (`HasMany`).
   * **Scopes & Helper:**
     * `scopeFromActiveUsers($query)`: Memastikan hanya item dari `users.status = 'active'` yang dikembalikan.
     * `isAvailable()`, `isLocked()`, `getFormattedPriceAttribute()`, `getPrimaryImageUrlAttribute()`.
     * `deleteStoredImages()`: Menghapus file unggahan dari disk `public` (mengabaikan asset statis `images/...` dan URL `http/https`).
3. **[`ItemImage.php`](../app/Models/ItemImage.php)**
   * **Relasi:** `item()`.
   * **Accessor:** `getUrlAttribute()` (resolusi URL placeholder, URL eksternal, `asset('images/...')`, atau `asset('storage/...')`).
4. **[`Claim.php`](../app/Models/Claim.php)**
   * **Relasi:** `item()`, `claimant()` (`User` via `claimant_id`), `rating()` (`HasOne`).
   * **Helper:** `isPending()`, `isApproved()`, `isRejected()`.
5. **[`Rating.php`](../app/Models/Rating.php) & [`Report.php`](../app/Models/Report.php)**
   * Mendefinisikan relasi ke `Claim`, `User`, dan `Item`, serta helper status `isOpen()` dan `isResolved()` pada `Report`.

### B. Controllers (`app/Http/Controllers/`)

* **[`HomeController.php`](../app/Http/Controllers/HomeController.php)**
  * `index()`: Mengambil 6 barang terbaru dari user aktif (`Item::fromActiveUsers()`), seluruh `Item::CATEGORIES`, menghitung statistik barang user yang login (`$userSharedCount`, `$myActiveCount`, `$myPendingClaimsCount`), dan 4 listing terbaru milik user (`$myItems`).
* **[`ItemController.php`](../app/Http/Controllers/ItemController.php)**
  * `index(Request $request)`: Query katalog dengan filter `search`, `mode`, `category` (termasuk mapping kategori lama), `condition`, `faculty`, `available_only`, serta `sort` (`latest`, `price_asc`, `price_desc`), paginated 6 item per halaman + statistik katalog.
  * `show(Item $item)`: Eager load `user`, `images`, `claims`; mengembalikan `404` jika pemilik berstatus `suspended` (kecuali dilihat Admin); mencari klaim user saat ini; serta memuat hingga 3 `relatedItems` dari user aktif.
  * `create()`: Menampilkan form pasang barang dengan `CATEGORIES` dan `CONDITIONS`.
  * `store(Request $request)`: Validasi via `validateItemInput()`, membuat item (`price` di-null-kan jika bukan `harga_pas`, `barter_request` di-null-kan jika bukan `barter`), dan menyimpan foto via `storeItemPhotos()` atau fallback ke SVG placeholder.
  * `myItems(Request $request)`: Daftar barang milik user dengan filter `status` (`available` | `locked`), paginated 8 per halaman + 4 metrik statistik.
  * `edit(Item $item)` & `update(Request $request, Item $item)`: Memastikan kepemilikan (403 jika bukan pemilik) dan menolak jika barang sudah `locked`. Saat `update()`, jika ada `photos[]` baru, foto lama dihapus lewat `deleteStoredImages()` lalu diganti dengan unggahan baru.
  * `destroy(Item $item)`: Verifikasi kepemilikan (403 jika bukan pemilik), hapus file fisik di storage (`deleteStoredImages()`), lalu hapus record database (diizinkan untuk `available` maupun `locked`).
* **[`ClaimController.php`](../app/Http/Controllers/ClaimController.php)**
  * `store(Request $request, Item $item)`: Mencegah klaim ke barang sendiri, pemilik `suspended`, barang non-`available`, dan klaim duplikat dari user yang sama; mewajibkan `offered_item_desc` saat mode `barter`.
  * `incoming(Request $request)`: Daftar pengajuan masuk dengan filter `status` dan `item_id` serta counter per tab.
  * `approve(Request $request, Claim $claim)`: Otorisasi pemilik + status `pending`, lalu eksekusi `DB::transaction()` + `Item::lockForUpdate()` untuk mengunci item (`locked`), menyetujui klaim terpilih (`approved`), dan menolak otomatis klaim `pending` lain (`rejected`).
  * `reject(Request $request, Claim $claim)`: Otorisasi pemilik + ubah status klaim `pending` menjadi `rejected`.
  * `myClaims(Request $request)`: Daftar riwayat pengajuan milik user dengan filter status dan statistik counter.
* **[`AdminController.php`](../app/Http/Controllers/AdminController.php)**
  * `dashboard(Request $request)`: Menampilkan metrik platform (`totalStudents`, `totalItems`, `activeItems`, `lockedItems`, `suspendedStudents`), paginasi terpisah untuk listing barang (`items_page`) dengan filter search/status/mode dan akun mahasiswa (`users_page`) dengan filter search/status/faculty.
  * `destroyItem(Request $request, Item $item)`: Menghapus file foto dan record item permanen.
  * `suspendUser(Request $request, User $user)`: Validasi alasan (`min:5`), menolak suspend sesama admin/diri sendiri, dan set `status = 'suspended'`.
  * `activateUser(Request $request, User $user)`: Mengaktifkan kembali akun dan menghapus `suspend_reason`.
* **[`ProfileController.php`](../app/Http/Controllers/ProfileController.php)**
  * `edit()`, `update(ProfileUpdateRequest $request)` (me-reset `email_verified_at` jika email berubah), dan `destroy()` (membersihkan foto item user di storage terlebih dahulu sebelum menghapus user dan mengakhiri sesi).

### C. Middleware, Form Requests & Config/Seeders

* **[`EnsureAdmin.php`](../app/Http/Middleware/EnsureAdmin.php)**: Mengembalikan `403` jika user belum login atau `! auth()->user()->isAdmin()`.
* **[`EnsureNotSuspended.php`](../app/Http/Middleware/EnsureNotSuspended.php)**: Jika user yang terautentikasi berstatus `suspended`, langsung logout, invalidate session, regenerate CSRF token, dan redirect ke `/login`.
* **[`LoginRequest.php`](../app/Http/Requests/Auth/LoginRequest.php)**: Menerima field `email` (email atau NIM), mengecek keberadaan user, mengecek status `suspended`, mengecek password dengan `Hash::check()`, dan mencatat hit rate limiter (`maxAttempts = 5`).
* **[`ProfileUpdateRequest.php`](../app/Http/Requests/ProfileUpdateRequest.php)**: Validasi `name`, `email` (unique kecuali user sendiri), dan field akademik opsional (`faculty`, `study_program`, `semester`, `batch`, `phone`).
* **[`config/waris.php`](../config/waris.php), [`AdminSeeder.php`](../database/seeders/AdminSeeder.php) & [`TestUserSeeder.php`](../database/seeders/TestUserSeeder.php)**: Mendefinisikan 3 admin bawaan (`admin1@waris.in`..`admin3@waris.in`) dan 2 akun mahasiswa testing bawaan (`user1@waris.in`, `user2@waris.in`) yang passwordnya dibaca dari `.env` melalui trait `SeedsConfiguredUsers`. `AdminSeeder` juga menghapus akun legacy `admin@waris.in` berpassword lemah dan memakai fallback password acak 16 karakter jika env belum diisi.
* **[`DatabaseSeeder.php`](../database/seeders/DatabaseSeeder.php)**: Memanggil `AdminSeeder` dan `TestUserSeeder` sehingga menghasilkan database bersih tanpa listing barang atau data transaksi dummy.

---

## 4. Rincian Frontend Views & Komponen (`resources/views/`)

### Layouts
* [`layouts/app.blade.php`](../resources/views/layouts/app.blade.php): Kerangka utama aplikasi (Google Fonts Plus Jakarta Sans, `@vite`, flash banner `success`/`error`/`info`, `$slot`, footer, dan `<x-confirm-dialog />`).
* [`layouts/guest.blade.php`](../resources/views/layouts/guest.blade.php): Kerangka halaman autentikasi tanpa navbar penuh.
* [`layouts/navigation.blade.php`](../resources/views/layouts/navigation.blade.php): Navbar sticky desktop & drawer mobile dengan badge jumlah pengajuan masuk `pending`, link **Portal Admin** (khusus admin), dan dropdown profil dinamis (`Akun Admin Kampus` vs `Akun Mahasiswa`).
* [`layouts/footer.blade.php`](../resources/views/layouts/footer.blade.php): Trust strip 3 fitur, ringkasan brand, navigasi cepat, dan pintasan filter 3 mode transaksi.

### Halaman Fitur
* [`dashboard.blade.php`](../resources/views/dashboard.blade.php): Beranda utama berisi sapaan pengguna, panel tracking cepat **Barang yang Sedang Kamu Tawarkan / Jual**, hero pengenalan platform & statistik mode, tombol filter kategori `flex-wrap`, serta grid **Baru Ditawarkan di Kampus**.
* [`items/index.blade.php`](../resources/views/items/index.blade.php): Katalog jelajah lengkap dengan 3 kartu statistik, filter search/fakultas/mode/kategori/kondisi/tersedia-saja/sorting, grid kartu barang, pagination, dan banner CTA.
* [`items/show.blade.php`](../resources/views/items/show.blade.php): Galeri foto interaktif Alpine.js, highlight harga/barter, profil pemilik, rencana COD kampus, tombol aksi kondisional pemilik vs peminat, sticky bottom CTA mobile, modal pengajuan klaim/barter, dan rekomendasi barang terkait.
* [`items/create.blade.php`](../resources/views/items/create.blade.php): Formulir 4 langkah progresif dengan validasi visual upload 3 foto (`handleImageGlobal` + sinkronisasi Alpine), field harga/barter bersyarat, dan *Live Preview Kartu Katalog* sticky.
* [`items/edit.blade.php`](../resources/views/items/edit.blade.php): Edit rincian barang menggunakan `@js(...)`, pratinjau foto saat ini, dan opsi ganti seluruh foto barang.
* [`items/my-items.blade.php`](../resources/views/items/my-items.blade.php): Manajemen barang milik user dengan 4 kartu statistik, filter tab status, jumlah peminat, dan tombol aksi (`Lihat`, `Edit` hanya saat `available`, `Peminat`, `Hapus`).
* [`claims/incoming.blade.php`](../resources/views/claims/incoming.blade.php): Dashboard pengajuan masuk bagi pemilik barang, filter tab status & dropdown item, info pesan/barter peminat, modal konfirmasi approve atomik, serta pembukaan kontak WhatsApp (`wa.me`) setelah disetujui.
* [`claims/my-claims.blade.php`](../resources/views/claims/my-claims.blade.php): Dashboard pemantauan status klaim milik peminat (`pending`/`approved`/`rejected`) beserta kartu info kontak pemilik & titik temu COD saat status `approved`.
* [`admin/dashboard.blade.php`](../resources/views/admin/dashboard.blade.php): Portal moderasi admin berisi 4 metrik platform, tab **Moderasi Listing Barang (FR-10)** dan tab **Kelola Mahasiswa & Suspend (FR-11)** dengan modal konfirmasi alasan suspend dan hapus listing permanen.
* [`profile/edit.blade.php`](../resources/views/profile/edit.blade.php) & `profile/partials/*`: Pengaturan profil lengkap termasuk data akademik (`faculty`, `study_program`, `semester`, `batch`, `phone`), ubah password, dan hapus akun dengan modal konfirmasi.
* `auth/*`: `login`, `register`, `forgot-password`, `reset-password`, `confirm-password`, `verify-email` — seluruhnya berbahasa Indonesia dengan tema `waris.in`.

### Komponen Blade (`resources/views/components/`)
* `item-card.blade.php`: Kartu listing reusable dengan badge mode & status di atas thumbnail, kategori/waktu, judul, deskripsi singkat, kondisi, info barter, serta avatar/fakultas pemilik.
* `item-delete-button.blade.php`: Tombol form `DELETE` dengan dialog konfirmasi dinamis (pesan peringatan ekstra jika status item `locked`).
* `confirm-dialog.blade.php`: Global confirmation modal Alpine.js yang menangkap event `data-confirm` dan `@open-confirm-dialog.window`.
* `icon.blade.php`: Kumpulan ikon SVG inline terpusat (`search`, `gift`, `tag`, `repeat`, `package`, `map-pin`, `clock`, `user`, `check`, `shield`, `trash`, dll.).
* Komponen form/UI Breeze bertema `waris-*`: `application-logo`, `auth-session-status`, `danger-button`, `dropdown`, `dropdown-link`, `input-error`, `input-label`, `modal`, `nav-link`, `primary-button`, `responsive-nav-link`, `secondary-button`, `text-input`.

---

## 5. Suite Pengujian (`tests/`)

Konfigurasi [`phpunit.xml`](../phpunit.xml) menjalankan suite dengan `DB_CONNECTION=sqlite` (`:memory:`), `SESSION_DRIVER=array`, `CACHE_STORE=array`, dan `MAIL_MAILER=array`.

| File Test | Fokus Pengujian |
| :--- | :--- |
| [`EndToEndScenarioTest.php`](../tests/Feature/EndToEndScenarioTest.php) | Alur lengkap dari listing $\rightarrow$ multi-klaim $\rightarrow$ atomic approval & auto-lock $\rightarrow$ kontak terbuka $\rightarrow$ moderasi admin (hapus listing & suspend user). |
| [`ClaimTransactionTest.php`](../tests/Feature/ClaimTransactionTest.php) | Pengajuan klaim, blokir klaim barang sendiri, blokir klaim ganda, atomic lock (approve 1 menolak lainnya), reject manual, dan tampilan `claims.incoming` / `claims.my`. |
| [`AdminModerationTest.php`](../tests/Feature/AdminModerationTest.php) | Proteksi tamu & mahasiswa ke `/admin`, akses admin, hapus listing, suspend/activate user, blokir suspend sesama admin, serta penyembunyian barang & pemblokiran klaim akun `suspended`. |
| [`ItemCreateTest.php`](../tests/Feature/ItemCreateTest.php) | Render halaman `items.create` (`x-data="itemCreateForm()"`) dan penyimpanan listing beserta detail kategori & COD. |
| [`ItemDetailTest.php`](../tests/Feature/ItemDetailTest.php) | Render detail barang untuk tamu, tombol manajemen pemilik vs CTA modal peminat, rendering dashboard `myItems`, penghapusan item `available`/`locked` beserta pembersihan storage, dan penolakan edit item `locked`. |
| [`ProfileTest.php`](../tests/Feature/ProfileTest.php) | Render profil, update nama/email & reset verifikasi email, hapus akun dengan validasi password, serta pembersihan foto item saat akun dihapus. |
| `tests/Feature/Auth/*` | `AuthenticationTest`, `RegistrationTest` (`study_program`, `semester`), `EmailVerificationTest`, `PasswordConfirmationTest`, `PasswordResetTest`, `PasswordUpdateTest`. |
