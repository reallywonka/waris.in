# Konfigurasi, Environment & Panduan Deployment — waris.in

Dokumen ini berisi acuan lengkap konfigurasi variabel environment (`.env`), manajemen akun admin bawaan, serta panduan deployment produksi pada **AWS EC2 Free Tier (Ubuntu 24.04 + Nginx + PHP 8.3/8.4-FPM + MySQL 8)**.

---

## 1. Referensi Environment Variables (`.env.example`)

| Variabel | Rekomendasi Lokal | Rekomendasi Produksi | Keterangan |
| :--- | :--- | :--- | :--- |
| `APP_NAME` | `"waris.in"` | `"waris.in"` | Nama aplikasi pada `<title>` & email |
| `APP_ENV` | `local` | `production` | Mode environment Laravel |
| `APP_KEY` | Hasil `php artisan key:generate` | Hasil `php artisan key:generate` *(unik per server)* | Kunci enkripsi sesi & cookie |
| `APP_DEBUG` | `true` | **`false`** | **Wajib `false`** di produksi agar stack trace tidak bocor |
| `APP_URL` | `http://localhost:8000` | `https://domain-kamu.com` | Base URL untuk `asset()` & tautan email |
| `APP_LOCALE` | `id` | `id` | Bahasa aplikasi (`APP_FAKER_LOCALE=id_ID`) |
| `DB_CONNECTION` | `mysql` | `mysql` | Driver basis data (atau `sqlite` untuk testing cepat) |
| `DB_HOST` | `127.0.0.1` | `127.0.0.1` *(MySQL di EC2)* / endpoint RDS | Host basis data |
| `DB_PORT` | `3306` | `3306` | Port MySQL |
| `DB_DATABASE` | `waris_in` | `waris_in_prod` *(sesuai DB server)* | Nama database |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / `""` | User MySQL khusus + password kuat | Hindari memakai `root` tanpa password di server |
| `SESSION_DRIVER` | `database` | `database` | Menyimpan sesi di tabel `sessions` |
| `CACHE_STORE` | `database` | `database` | Menyimpan cache di tabel `cache` |
| `QUEUE_CONNECTION` | `database` | `database` *(atau `sync` jika tanpa worker)* | Menyimpan antrean job di tabel `jobs` |
| `FILESYSTEM_DISK` | `local` | `local` *(disk `public` dipakai eksplisit untuk foto barang)* | Foto barang tersimpan di `storage/app/public/items` |
| `MAIL_MAILER` | `log` | `smtp` / `ses` *(Amazon SES)* | `log` hanya menulis email reset password ke `storage/logs/laravel.log` |
| `ADMIN_1_EMAIL` .. `ADMIN_3_EMAIL` | `admin1@waris.in` .. `admin3@waris.in` | Email pengelola resmi | Dibaca oleh `config/waris.php` |
| `ADMIN_1_PASSWORD` .. `ADMIN_3_PASSWORD` | Password kuat unik lokal | Password kuat unik khusus produksi | Dibaca oleh `AdminSeeder`; jangan pernah di-commit ke Git |

> **Catatan Keamanan `.env`:** File `.env` terdaftar di `.gitignore` dan **tidak boleh** dimasukkan ke repositori maupun diletakkan di direktori yang bisa diakses publik.

---

## 2. Pengelolaan Akun Admin (`AdminSeeder` vs `DatabaseSeeder`)

* Aplikasi menyediakan **3 akun admin bawaan** yang dikonfigurasi di [`config/waris.php`](../config/waris.php) dengan identitas default `ADMIN001` (`admin1@waris.in`), `ADMIN002` (`admin2@waris.in`), dan `ADMIN003` (`admin3@waris.in`).
* **Saat setup produksi (server live):** Jalankan **hanya `AdminSeeder`** agar data mahasiswa dan barang dummy demo di `DatabaseSeeder` tidak masuk ke aplikasi live:
  ```bash
  php artisan db:seed --class=AdminSeeder --force
  ```
* Jika salah satu `ADMIN_*_PASSWORD` dibiarkan kosong atau bernilai `'password'`, `AdminSeeder` secara otomatis membuatkan password acak 16 karakter dan menampilkannya di output terminal saat seeding berjalan.

---

## 3. Panduan Deployment Produksi di AWS EC2 (Free Tier)

Spesifikasi Free Tier (seperti `t3.micro` / `t2.micro` dengan **1 GB RAM** dan **20–30 GB EBS gp3**) sudah memadai untuk menjalankan `waris.in`, dengan penyesuaian **Swap File** (agar `composer install` & `npm run build` tidak kehabisan memori) serta **batas ukuran upload Nginx/PHP** (karena fitur pasang/edit barang mengizinkan hingga 3 foto × 2 MB).

### Langkah 1: Konfigurasi EC2 & Security Group di AWS Console
1. **AMI:** Ubuntu Server 24.04 LTS.
2. **Instance Type:** `t3.micro` atau `t2.micro` (*Free tier eligible*).
3. **Storage:** Minimal `20 GB` `gp3`.
4. **Security Group (Inbound Rules):**
   * `22` (SSH) $\rightarrow$ Batasi ke *My IP*.
   * `80` (HTTP) $\rightarrow$ `0.0.0.0/0`.
   * `443` (HTTPS) $\rightarrow$ `0.0.0.0/0`.
   * *Jangan* membuka port MySQL (`3306`) ke `0.0.0.0/0`.
5. **Elastic IP (Disarankan):** Alokasikan Elastic IP dan kaitkan ke instance agar IP publik server tidak berubah setelah instance di-restart.

### Langkah 2: Buat Swap File 2 GB di Server Ubuntu
Masuk lewat SSH ke server EC2, lalu jalankan:
```bash
sudo fallocate -l 2G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
free -h
```

### Langkah 3: Install Nginx, PHP 8.3/8.4, Composer, Node.js & MySQL
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server git unzip curl software-properties-common

# Tambah PPA PHP terbaru (PHP 8.3 sesuai composer.json)
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install -y php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-gd php8.3-intl php8.3-cli

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js 22 LTS untuk Vite build
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

### Langkah 4: Konfigurasi Limit Upload PHP-FPM & Database MySQL
1. **Sesuaikan `php.ini` untuk upload hingga 3 foto × 2 MB:**
   Edit `/etc/php/8.3/fpm/php.ini`:
   ```ini
   upload_max_filesize = 5M
   post_max_size = 15M
   memory_limit = 256M
   ```
   Lalu restart PHP-FPM:
   ```bash
   sudo systemctl restart php8.3-fpm
   ```
2. **Buat database & user MySQL khusus:**
   ```bash
   sudo mysql
   ```
   ```sql
   CREATE DATABASE waris_in_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'waris_user'@'localhost' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_DB_KUAT';
   GRANT ALL PRIVILEGES ON waris_in_prod.* TO 'waris_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

### Langkah 5: Deploy Kode Aplikasi & Build Asset
```bash
cd /var/www
sudo git clone <URL_REPO_WARIS_IN> waris_in
sudo chown -R $USER:www-data /var/www/waris_in
cd /var/www/waris_in

cp .env.example .env
nano .env
```
Isi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, kredensial DB, dan `ADMIN_1_*`..`ADMIN_3_*`), lalu lanjutkan:
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate --force

npm ci
NODE_OPTIONS="--max-old-space-size=1536" npm run build

php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan storage:link

sudo chown -R www-data:www-data /var/www/waris_in/storage /var/www/waris_in/bootstrap/cache
sudo chmod -R 775 /var/www/waris_in/storage /var/www/waris_in/bootstrap/cache

php artisan optimize
```

### Langkah 6: Konfigurasi Nginx Virtual Host
Buat `/etc/nginx/sites-available/waris_in`:
```nginx
server {
    listen 80;
    server_name domain-kamu.com www.domain-kamu.com; # atau IP EC2 sementara
    root /var/www/waris_in/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    # Wajib >= 10M agar upload 3 foto x 2MB tidak terkena error 413 Request Entity Too Large
    client_max_body_size 10M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Aktifkan konfigurasi & reload Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/waris_in /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

### Langkah 7: Aktifkan HTTPS (SSL Gratis Let's Encrypt)
Jika sudah memiliki domain yang diarahkan via `A record` ke Elastic IP EC2:
```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-kamu.com -d www.domain-kamu.com
```
> *Catatan Reverse Proxy:* Jika menggunakan Cloudflare Proxy atau AWS Application Load Balancer (HTTPS terminated di luar EC2), tambahkan konfigurasi `$middleware->trustProxies(at: '*');` di [`bootstrap/app.php`](../bootstrap/app.php) agar redirect HTTPS dan IP client terbaca akurat.

---

## 4. Prosedur Update Rilis di Server

Setiap kali ada pembaruan kode dari Git (`main`):
```bash
cd /var/www/waris_in
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && NODE_OPTIONS="--max-old-space-size=1536" npm run build
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
sudo chown -R www-data:www-data storage bootstrap/cache
php artisan up
```

---

## 5. Checklist Pemecahan Masalah Umum (Troubleshooting)

| Gejala di Server | Penyebab Umum | Solusi |
| :--- | :--- | :--- |
| Foto yang baru di-upload tidak tampil (404) | Symlink `public/storage` belum dibuat atau `APP_URL` masih `localhost` | Jalankan `php artisan storage:link`, samakan `APP_URL` di `.env`, lalu `php artisan config:clear`. |
| Error `413 Payload Too Large` saat upload foto dari HP | Default `client_max_body_size` Nginx hanya `1M` | Pastikan `client_max_body_size 10M;` terpasang di server block Nginx dan `reload`. |
| `npm run build` terhenti / *Killed* di EC2 | RAM 1 GB Free Tier habis saat compile Vite/Tailwind | Pastikan swap file 2 GB aktif (`free -h`) dan jalankan ulang dengan `NODE_OPTIONS="--max-old-space-size=1536"`. |
| Error 500 `Permission denied` pada `storage/logs` | Kepemilikan folder `storage` bukan `www-data` | Jalankan `sudo chown -R www-data:www-data storage bootstrap/cache`. |
| Password Admin tidak diterima saat login | `AdminSeeder` dijalankan sebelum mengisi `ADMIN_*_PASSWORD` di `.env` | Isi `ADMIN_1_*` s.d. `ADMIN_3_*` di `.env` lalu jalankan ulang `php artisan db:seed --class=AdminSeeder --force`. |
