# Build Verification

Tanggal build: 16 Juli 2026

## Pemeriksaan yang berhasil dijalankan

- Laravel framework berhasil bootstrap.
- 83 routes terdaftar; 80 named routes; tidak ada nama route duplikat.
- 78 controller actions diperiksa dan seluruh class/method tersedia.
- 126 file PHP aplikasi, migration, seeder, config, route, test, dan tools lolos `php -l` pada saat verifikasi terakhir sebelum packaging.
- 35 Blade templates berhasil di-compile dan hasil PHP-nya lolos lint.
- Katalog `schemes.json` tervalidasi: 10 skema, 53 section, 619 field unik, 210 dokumen; tidak ada reference conditional yang hilang.
- Semua migration berhasil dikompilasi menjadi SQL MySQL/MariaDB: 207 statement, 419 baris.
- PDF sample berhasil dibuat, dikenali sebagai PDF 1.4 A4 dua halaman, dan dirender menjadi gambar untuk inspeksi visual.
- Autoload dan seluruh controller route action berhasil di-resolve.

## Pengujian yang disediakan

- Unit test Conditional Rule Evaluator.
- Unit test Simple PDF writer.
- Feature test public tracking privacy.
- Feature test role access.
- Feature test workflow transition.
- Feature test form snapshot/versioning.

## Batas environment build

Container build yang digunakan tidak menyediakan PDO database driver, `ext-dom`, `ext-mbstring`, dan `ext-zip`. Karena itu test integrasi database tidak dijalankan di container ini. Test sudah disertakan dan harus dijalankan di server UAT yang memenuhi preflight:

```bash
php tools/preflight.php
php artisan test
```

Keterbatasan environment tersebut bukan disembunyikan sebagai hasil “semua test lulus”. Deployment production tetap mensyaratkan UAT end-to-end dan verifikasi visual dokumen resmi GIS.
