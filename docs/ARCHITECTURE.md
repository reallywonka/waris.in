# Arsitektur & Desain Sistem — waris.in

Dokumen ini menjelaskan arsitektur teknis aktual (*as-built*) dari aplikasi **waris.in**, mencakup pola desain aplikasi, alur transaksi atomik, skema basis data, mekanisme keamanan, penyimpanan file, serta sistem desain antarmuka.

---

## 1. Gambaran Umum Arsitektur

`waris.in` dibangun dengan arsitektur **Server-Side Rendered (SSR) Monolith MVC** menggunakan **Laravel 13**, **Blade Components**, dan **Alpine.js** untuk interaktivitas ringan di sisi klien, serta **MySQL** (atau SQLite saat testing) sebagai penyimpanan relasional, session, cache, dan antrean default.

```mermaid
flowchart LR
    Browser["Browser Desktop & Mobile"] --> WebServer["Nginx / Laragon Web Server"]
    WebServer --> PublicIdx["public/index.php + public/build (Vite Assets)"]
    PublicIdx --> Middleware["Global Web Middleware (EnsureNotSuspended, Session, CSRF)"]
    Middleware --> Router["routes/web.php & routes/auth.php"]
    Router --> Controllers["Controllers (Home, Item, Claim, Admin, Profile, Auth)"]
    Controllers --> Models["Eloquent Models & Scopes (User, Item, Claim, ItemImage)"]
    Controllers --> Views["Blade Views + Alpine.js + Tailwind Tokens"]
    Models --> DB[("MySQL Database")]
    Controllers --> Storage["Local Public Disk (storage/app/public/items)"]
    Storage --> Symlink["public/storage Symlink"]
```

### Pilihan Desain Arsitektural Utama
* **Tanpa Build SPA Terpisah:** Seluruh routing, validasi, otorisasi, dan rendering HTML dikerjakan oleh Laravel Blade sehingga SEO, *first-paint speed*, dan pengembangan tim tetap cepat serta sederhana.
* **Database-backed Runtime Defaults:** Berdasarkan `.env.example` dan konfigurasi proyek, `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan `QUEUE_CONNECTION=database` disiapkan agar aplikasi dapat berjalan di 1 server VPS/EC2 tanpa ketergantungan wajib terhadap Redis.
* **Single-Server Local File Storage:** Foto unggahan barang disimpan di disk `public` (`storage/app/public/items`) dan disajikan melalui symbolic link `public/storage`. Jika di kemudian hari sistem bermigrasi ke arsitektur multi-node atau container ephemeral, disk `s3` telah tersedia di `config/filesystems.php`.

---

## 2. Alur Transaksi Inti & Engine *Atomic Auto-Lock*

Salah satu risiko utama sistem pertukaran/klaim barang adalah *race condition* ketika dua pengajuan klaim disetujui bersamaan atau ketika status barang berubah saat transaksi berlangsung. Masalah ini ditangani langsung pada `ClaimController::approve()`.

```mermaid
sequenceDiagram
    actor Owner as Pemilik Barang
    actor Claimant1 as Peminat A
    actor Claimant2 as Peminat B
    participant Ctrl as ClaimController
    participant DB as MySQL Transaction

    Claimant1->>Ctrl: POST /barang/{item}/klaim
    Ctrl->>DB: Simpan Claim #1 (status: pending)
    Claimant2->>Ctrl: POST /barang/{item}/klaim
    Ctrl->>DB: Simpan Claim #2 (status: pending)

    Owner->>Ctrl: POST /pengajuan/{claim1}/setujui
    Ctrl->>Ctrl: Cek otorisasi pemilik & status claim1 === pending
    Ctrl->>DB: Mulai DB::transaction()
    Ctrl->>DB: SELECT ... FROM items WHERE id = ? FOR UPDATE
    alt item.status === 'available'
        Ctrl->>DB: UPDATE items SET status = 'locked'
        Ctrl->>DB: UPDATE claims SET status = 'approved' WHERE id = claim1
        Ctrl->>DB: UPDATE claims SET status = 'rejected' WHERE item_id = item AND id != claim1 AND status = 'pending'
        DB-->>Ctrl: Commit Transaksi
        Ctrl-->>Owner: Kontak WA Peminat A terbuka
    else item.status !== 'available'
        DB-->>Ctrl: Rollback Transaksi + Exception
        Ctrl-->>Owner: Redirect error gagal persetujuan
    end
```

### State Machine Status Barang & Klaim

```mermaid
stateDiagram-v2
    [*] --> available : Barang dipasang (ItemController@store)
    available --> locked : Salah satu klaim disetujui (ClaimController@approve)
    locked --> [*] : Barang dihapus setelah COD selesai / dibatalkan (ItemController@destroy / Admin)
```

* **`items.status`**:
  * `available`: Tampil di katalog sebagai tersedia, dapat di-edit pemilik, dan menerima pengajuan klaim baru.
  * `locked`: Terkunci untuk peminat yang disetujui; tidak menerima klaim baru dan diblokir dari aksi `edit`/`update` pemilik (masih dapat dihapus oleh pemilik melalui konfirmasi khusus di `x-item-delete-button`, maupun oleh Admin).
* **`claims.status`**:
  * `pending`: Menunggu keputusan pemilik.
  * `approved`: Pengajuan diterima, kontak kedua pihak (`items.contact_info` dan `claims.contact_info`) saling terbuka di dashboard masing-masing.
  * `rejected`: Ditolak secara manual oleh pemilik (`ClaimController@reject`) atau otomatis oleh sistem saat klaim lain disetujui.

---

## 3. Skema Basis Data & Relasi Eloquent

Aplikasi menggunakan **9 file migrasi** di `database/migrations/`.

### Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ ITEMS : "memiliki (user_id)"
    USERS ||--o{ CLAIMS : "mengajukan (claimant_id)"
    USERS ||--o{ RATINGS : "memberi / menerima"
    USERS ||--o{ REPORTS : "melaporkan (reporter_id)"
    ITEMS ||--o{ ITEM_IMAGES : "memiliki foto (item_id)"
    ITEMS ||--o{ CLAIMS : "menerima klaim (item_id)"
    ITEMS ||--o{ REPORTS : "dilaporkan (item_id)"
    CLAIMS ||--o| RATINGS : "memiliki ulasan (claim_id)"

    USERS {
        bigint id PK
        string name
        string nim UK
        string email UK
        string password
        string google_id
        string avatar
        string phone
        string faculty
        string study_program
        tinyint semester
        string batch
        enum role "mahasiswa | admin"
        enum status "active | suspended"
        text suspend_reason
    }

    ITEMS {
        bigint id PK
        bigint user_id FK
        string title
        string category
        string condition
        string condition_note
        text description
        enum mode "gratis | harga_pas | barter"
        uint price
        string barter_request
        text contact_info
        string meetup_location
        string time_handover
        enum status "available | locked"
    }

    ITEM_IMAGES {
        bigint id PK
        bigint item_id FK
        string image_path
        boolean is_primary
    }

    CLAIMS {
        bigint id PK
        bigint item_id FK
        bigint claimant_id FK
        string contact_info
        text message
        text offered_item_desc
        enum status "pending | approved | rejected"
    }

    RATINGS {
        bigint id PK
        bigint claim_id FK
        bigint rater_id FK
        bigint rated_user_id FK
        tinyint score
    }

    REPORTS {
        bigint id PK
        bigint reporter_id FK
        bigint item_id FK
        string reason
        text details
        enum status "open | resolved"
    }
```

### Rincian Tabel & Migrasi

1. **`users`** (`0001_01_01_000000_create_users_table.php` & `2026_11_22_180800_add_study_program_and_semester_to_users_table.php`)
   * `id` (`bigIncrements`), `name` (`string`), `nim` (`string`, `nullable`, `unique`), `email` (`string`, `unique`), `email_verified_at` (`timestamp`, `nullable`), `password` (`string`, `nullable`), `google_id` (`string`, `nullable`, `index`), `avatar` (`string`, `nullable`), `phone` (`string`, `nullable`), `faculty` (`string`, `nullable`), `study_program` (`string`, `nullable`), `semester` (`unsignedTinyInteger`, default `1`), `batch` (`string`, `nullable`), `role` (`enum('mahasiswa','admin')`, default `'mahasiswa'`, `index`), `status` (`enum('active','suspended')`, default `'active'`, `index`), `suspend_reason` (`text`, `nullable`), `remember_token`, `timestamps`.
   * Juga membuat tabel bawaan Laravel: `password_reset_tokens` dan `sessions`.
2. **`cache` & `cache_locks`** (`0001_01_01_000001_create_cache_table.php`)
   * Mendukung driver `CACHE_STORE=database`.
3. **`jobs`, `job_batches`, `failed_jobs`** (`0001_01_01_000002_create_jobs_table.php`)
   * Mendukung driver `QUEUE_CONNECTION=database`.
4. **`items`** (`2026_11_19_154859_create_items_table.php`)
   * `id`, `user_id` (`foreignId -> users.id`, `cascadeOnDelete`), `title`, `category` (default `'Lainnya'`), `condition` (default `'Bekas Layak Pakai'`), `condition_note` (`nullable`), `description` (`text`), `mode` (`enum('gratis','harga_pas','barter')`, `index`), `price` (`unsignedInteger`, `nullable`), `barter_request` (`nullable`), `contact_info` (`text`), `meetup_location` (`nullable`), `time_handover` (`nullable`), `status` (`enum('available','locked')`, default `'available'`, `index`), `timestamps`.
5. **`item_images`** (`2026_11_19_154900_create_item_images_table.php`)
   * `id`, `item_id` (`foreignId -> items.id`, `cascadeOnDelete`), `image_path` (`string`), `is_primary` (`boolean`, default `false`), `timestamps`.
6. **`claims`** (`2026_11_19_154901_create_claims_table.php`)
   * `id`, `item_id` (`foreignId -> items.id`, `cascadeOnDelete`), `claimant_id` (`foreignId -> users.id`, `cascadeOnDelete`), `contact_info` (`string`), `message` (`text`, `nullable`), `offered_item_desc` (`text`, `nullable`), `status` (`enum('pending','approved','rejected')`, default `'pending'`, `index`), `timestamps`.
7. **`ratings` & `reports`** (`2026_11_19_154903_create_ratings_table.php` & `2026_11_19_154904_create_reports_table.php`)
   * Skema dan model (`Rating`, `Report`) sudah tersedia lengkap dengan relasi di `User`, `Item`, dan `Claim` sebagai fondasi fitur pengembangan lanjutan (ulasan pasca-COD & pelaporan listing); belum diekspos pada route publik MVP.

---

## 4. Desain Keamanan, Otorisasi & Integritas Data

| Aspek Keamanan | Mekanisme Implementasi | Lokasi Kode |
| :--- | :--- | :--- |
| **Autentikasi Dual Identifier + Throttling** | Mahasiswa dapat login dengan `email` maupun `nim`. Kegagalan dibatasi maksimal 5 percobaan per kombinasi input + IP (`RateLimiter`, lockout event). | [`LoginRequest.php`](../app/Http/Requests/Auth/LoginRequest.php) |
| **Penegakan Status Suspended (Realtime)** | Middleware `EnsureNotSuspended` terdaftar di seluruh grup `web` (`bootstrap/app.php`), sehingga akun yang baru disuspend saat sedang login langsung di-logout, session di-invalidate, dan dialihkan ke `/login` beserta alasan penangguhan. LoginRequest juga menolak akun `suspended` sejak awal. | [`EnsureNotSuspended.php`](../app/Http/Middleware/EnsureNotSuspended.php), [`bootstrap/app.php`](../bootstrap/app.php) |
| **Isolasi Listing Akun Suspended** | Scope `Item::fromActiveUsers()` memfilter query di Beranda, Katalog, statistik Katalog, dan barang terkait. `ItemController@show` mengembalikan `404` untuk non-admin, dan `ClaimController@store` menolak pengajuan klaim. | [`Item.php`](../app/Models/Item.php), [`HomeController.php`](../app/Http/Controllers/HomeController.php), [`ItemController.php`](../app/Http/Controllers/ItemController.php), [`ClaimController.php`](../app/Http/Controllers/ClaimController.php) |
| **Kontrol Akses Admin** | Middleware `admin` (`EnsureAdmin`) memvalidasi `auth()->check() && auth()->user()->isAdmin()` pada prefix `/admin`. `AdminController@suspendUser` juga menolak suspend terhadap sesama admin atau diri sendiri. | [`EnsureAdmin.php`](../app/Http/Middleware/EnsureAdmin.php), [`AdminController.php`](../app/Http/Controllers/AdminController.php) |
| **Proteksi Kepemilikan & Status Barang** | `edit`, `update`, dan `destroy` memverifikasi `$item->user_id === auth()->id()` (403 jika bukan pemilik). Barang berstatus `locked` diblokir dari `edit`/`update`. `approve`/`reject` memverifikasi kepemilikan barang atas klaim terkait. | [`ItemController.php`](../app/Http/Controllers/ItemController.php), [`ClaimController.php`](../app/Http/Controllers/ClaimController.php) |
| **Pencegahan Duplikasi & Self-Claim** | `ClaimController@store` melarang klaim terhadap barang sendiri, barang non-`available`, dan mencegah lebih dari 1 pengajuan dari `claimant_id` yang sama pada 1 item. | [`ClaimController.php`](../app/Http/Controllers/ClaimController.php) |
| **Sanitasi Input Mode Transaksi** | Jika `mode !== 'harga_pas'`, nilai `price` dipaksa `null`. Jika `mode !== 'barter'`, nilai `barter_request` dan `offered_item_desc` dipaksa `null`. | [`ItemController.php`](../app/Http/Controllers/ItemController.php), [`ClaimController.php`](../app/Http/Controllers/ClaimController.php) |
| **Manajemen Kredensial Akun Bawaan Tanpa Hardcode** | Password admin & akun testing tidak disimpan di git; `config/waris.php` membaca `ADMIN_1_*`..`ADMIN_3_*` dan `TEST_USER_1_*`..`TEST_USER_2_*` dari `.env`. Jika kosong/masih `'password'`, seeder memakai fallback `Str::password(16)`. | [`config/waris.php`](../config/waris.php), [`AdminSeeder.php`](../database/seeders/AdminSeeder.php), [`TestUserSeeder.php`](../database/seeders/TestUserSeeder.php) |
| **Pembersihan File Storage & XSS Escaping** | Menghapus atau mengganti foto barang dan menghapus akun (`ProfileController@destroy`) memanggil `Item::deleteStoredImages()` agar tidak meninggalkan file yatim di disk `public`. Data PHP ke Alpine di `create`/`edit` diserialisasi aman memakai `@js(...)`. | [`Item.php`](../app/Models/Item.php), [`ProfileController.php`](../app/Http/Controllers/ProfileController.php), [`edit.blade.php`](../resources/views/items/edit.blade.php) |

---

## 5. Manajemen Foto & Asset

### Foto Barang (`storage/app/public/items`)
1. Unggahan pada `items.create` dan `items.edit` dibatasi maksimal **3 file**, format **`jpeg, png, jpg, webp`**, ukuran maksimal **`2048` KB (2 MB)** per foto.
2. File disimpan via `$photo->store('items', 'public')`. Foto index ke-0 ditandai `is_primary = true`.
3. Jika pengguna tidak mengunggah foto saat `store()`, sistem membuat 1 record `ItemImage` yang menunjuk ke placeholder bawaan `images/placeholders/default.svg`.
4. Accessor `ItemImage::getUrlAttribute()` dan `Item::getPrimaryImageUrlAttribute()` mendukung 3 sumber path secara transparan:
   * URL eksternal (`http://` / `https://`) $\rightarrow$ dipakai langsung (misal gambar seeder Unsplash).
   * Path asset statis (`images/...`) $\rightarrow$ disajikan via `asset($path)` (misal SVG item seeder & default placeholder).
   * Path hasil upload (`items/...`) $\rightarrow$ disajikan via `asset('storage/'.$path)` melalui symlink `public/storage`.

---

## 6. Sistem Desain UI (`--waris-*` Tokens & Responsiveness)

Seluruh antarmuka memakai *design tokens* terpusat di [`resources/css/app.css`](../resources/css/app.css) yang diekspos ke kelas utilitas Tailwind pada [`tailwind.config.js`](../tailwind.config.js) dengan fungsi `cssVar()` berbasis `color-mix(in srgb, ...)`, sehingga mendukung opacity modifier seperti `bg-waris-primary/10`.

| Kelompok Token | CSS Custom Property | Nilai Hex | Kegunaan Utama |
| :--- | :--- | :--- | :--- |
| **Brand Primary (Deep Emerald)** | `--waris-primary` / `-hover` / `-soft` / `-border` / `-muted` | `#065F46`, `#064E3B`, `#ECFDF5`, `#A7F3D0`, `#047857` | Identitas kampus, tombol primer, badge **Gratis**, tab aktif |
| **Accent / CTA (Warm Amber)** | `--waris-accent` / `-hover` / `-soft` / `-border` / `-text` | `#D97706`, `#B45309`, `#FFFBEB`, `#FDE68A`, `#92400E` | CTA **Pasang Barang**, badge **Harga Pas**, notifikasi pengajuan masuk |
| **Barter (Teal)** | `--waris-barter` / `-hover` / `-soft` / `-border` / `-text` | `#0F766E`, `#115E59`, `#F0FDFA`, `#99F6E4`, `#115E59` | Badge & highlight mode **Barter** |
| **Surface & Neutral** | `--waris-bg`, `--waris-surface`, `-muted`, `-hover`, `--waris-border` | `#F8FAFC`, `#FFFFFF`, `#F1F5F9`, `#E2E8F0` | Latar aplikasi, kartu, garis pembatas |
| **Tipografi** | `--waris-text`, `-secondary`, `-muted`, `-subtle`, `-faint` | `#111827` s.d. `#9CA3AF` | Font utama **Plus Jakarta Sans** (Google Fonts) |
| **Semantik Status** | `--waris-danger` (`#E11D48`), `--waris-info` (`#0284C7`) | — | Hapus barang, suspend akun, status terkunci/info |

### Prinsip Responsif Multi-Perangkat
* **Layout & Overflow:** Container utama menggunakan `overflow-x-clip`, grid adaptif (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4`), dan `min-w-0` pada item flex agar teks `truncate` tidak mendorong lebar kartu di mobile (`360px+`).
* **Navigasi & Modal Mobile:** Navbar memakai drawer mobile (`#mobileDrawerMenu`) di bawah breakpoint `lg`, tombol CTA cepat `+ Pasang`, sticky bottom action bar pada `items/show` untuk layar `< lg`, serta modal konfirmasi global `<x-confirm-dialog />`.
