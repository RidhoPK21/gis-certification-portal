# Panduan Instalasi Lengkap

## 1. Kebutuhan server

- PHP 8.2 atau lebih baru.
- MySQL 8.0+ atau MariaDB 10.6+.
- Ekstensi PHP: `ctype`, `curl`, `dom`, `fileinfo`, `json`, `libxml`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `session`, `simplexml`, `tokenizer`, `zip`.
- Ekstensi yang disarankan: `bcmath`, `intl`, dan `opcache`.
- HTTPS aktif.
- Akses cron untuk scheduler dan queue.
- `mysqldump` untuk backup otomatis MySQL/MariaDB.

Jalankan pemeriksaan server:

```bash
php tools/preflight.php
```

## 2. Buat database terpisah

Contoh:

```sql
CREATE DATABASE giscert_certification_portal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE USER 'giscert_portal'@'localhost' IDENTIFIED BY 'PASSWORD-KUAT';
GRANT ALL PRIVILEGES ON giscert_certification_portal.* TO 'giscert_portal'@'localhost';
FLUSH PRIVILEGES;
```

Jangan memakai nama database website lama agar lifecycle, backup, dan rollback aplikasi ini tetap terisolasi.

## 3. Upload dan konfigurasi

```bash
unzip GIS_CERTIFICATION_PORTAL_LARAVEL_FULL_20260716.zip
cd GIS_CERTIFICATION_PORTAL_LARAVEL_FULL_20260716
cp .env.example .env
```

Isi minimal pada `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://permohonan.giscert.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=giscert_certification_portal
DB_USERNAME=giscert_portal
DB_PASSWORD=PASSWORD-KUAT

GIS_ADMIN_NAME="Super Administrator GIS"
GIS_ADMIN_EMAIL=admin@giscert.com
GIS_ADMIN_PASSWORD="PASSWORD-ADMIN-YANG-BARU"
```

Paket menyertakan `vendor/`. Untuk memastikan dependency sesuai server, Composer tetap dapat dijalankan:

```bash
composer install --no-dev --classmap-authoritative
```

## 4. Permission folder

Linux/cPanel:

```bash
chmod -R 775 storage bootstrap/cache
```

Pastikan user PHP-FPM dapat menulis ke `storage/` dan `bootstrap/cache/`. Jangan memberi permission `777` kecuali untuk diagnosis sementara dan langsung dikembalikan.

## 5. Instal database dan akun awal

```bash
php artisan key:generate
php artisan gis:install --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Perintah `gis:install` menjalankan migration, seeder role/permission, katalog skema/form, workflow, dan membuat Superadmin dari variabel `GIS_ADMIN_*`.

### Alternatif SQL manual

Untuk pemeriksaan DBA tersedia `database/schema/giscert_certification_portal.sql`. Namun setelah import SQL manual, seeder tetap harus dijalankan:

```bash
php artisan db:seed --class=RolePermissionSeeder --force
php artisan db:seed --class=SchemeCatalogSeeder --force
php artisan db:seed --class=WorkflowSeeder --force
```

## 6. Document root

Konfigurasi yang benar:

```text
DocumentRoot = /home/USER/apps/giscert-portal/public
```

Jangan mengarahkan web server ke root proyek karena `.env`, source code, private storage, dan konfigurasi tidak boleh dapat diakses publik.

### cPanel

Cara terbaik:

1. Buat subdomain, misalnya `permohonan.giscert.com`.
2. Atur document root subdomain langsung ke folder `.../GIS_CERTIFICATION_PORTAL_LARAVEL_FULL_20260716/public`.
3. Letakkan root aplikasi di luar `public_html` bila hosting mengizinkan.

Bila cPanel tidak mengizinkan document root ke folder `public`, letakkan core aplikasi di luar `public_html`, salin isi folder `public/` ke document root, lalu ubah dua path di `index.php` agar menunjuk ke `vendor/autoload.php` dan `bootstrap/app.php` di lokasi core. Jangan menyalin `.env` atau `storage/app/private` ke area publik.

## 7. Email dan queue

Contoh SMTP:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=noreply@giscert.com
MAIL_PASSWORD=PASSWORD-SMTP
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@giscert.com
MAIL_FROM_NAME="GIS Certification Portal"
GIS_EMAIL_NOTIFICATIONS=true
QUEUE_CONNECTION=database
```

Jalankan worker:

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=120
```

Pada shared hosting tanpa Supervisor, gunakan cron setiap menit:

```cron
* * * * * cd /home/USER/apps/giscert-portal && php artisan queue:work --stop-when-empty --tries=3 >> /dev/null 2>&1
```

## 8. Scheduler dan backup

```cron
* * * * * cd /home/USER/apps/giscert-portal && php artisan schedule:run >> /dev/null 2>&1
```

Scheduler menjalankan backup mingguan. Backup mencakup database serta private files di folder aplikasi, generated PDF, dan sertifikat. Simpan salinan backup di lokasi eksternal/off-site; folder lokal bukan satu-satunya strategi pemulihan bencana.

Uji manual:

```bash
php artisan gis:weekly-backup
```

## 9. Import master produk SNI

CSV/XLSX harus memiliki header minimal:

```text
product_code, product_name, category, sni_number, certification_system, is_active
```

Command:

```bash
php artisan gis:import-sni-products /home/USER/import/produk_sni.xlsx
```

Import juga tersedia melalui menu Superadmin → Master Produk SNI.

## 10. Instalasi UAT dengan data demo

Jangan gunakan pada database production:

```bash
php artisan gis:install --fresh --demo --force
```

Akun demo tercantum di README. Setelah UAT, buat database production baru dan jalankan instalasi tanpa `--demo`.

## 11. Checklist setelah instalasi

- Login Superadmin berhasil.
- HTTPS aktif dan `APP_URL` benar.
- Registrasi klien sesuai kebijakan GIS.
- Upload PDF/DOCX/XLSX/ZIP/RAR berhasil dan tidak bisa diakses dengan URL langsung.
- SMTP dan queue berhasil mengirim notifikasi.
- Nomor order mengikuti format tiap skema.
- Admin dapat generate PDF tinjauan.
- Auditor hanya melihat order yang ditugaskan.
- Link draft/final kedaluwarsa dan dapat direvoke.
- Cron scheduler dan backup berjalan.
- Akun demo dan password default tidak ada di production.

## 12. Update dan rollback

Sebelum update:

```bash
php artisan down
php artisan gis:weekly-backup
```

Setelah source baru dipasang:

```bash
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

Rollback migration hanya dilakukan setelah backup dan verifikasi dampak data. Untuk form master, gunakan versioning/publish; jangan mengubah arti field permohonan lama secara langsung.
