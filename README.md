# GIS Certification Client Portal & Internal Workflow System

Aplikasi Laravel mandiri untuk permohonan sertifikasi klien dan workflow internal **PT Global Inspeksi Sertifikasi**. Proyek ini dipisahkan dari website utama dan memakai database sendiri, sehingga perubahan modul sertifikasi tidak mengganggu modul website GIS yang sudah berjalan.

## Isi paket

- Laravel 12, PHP 8.2+, MySQL/MariaDB.
- Folder `vendor/` sudah disertakan agar paket dapat dipasang sebagai satu ZIP.
- UI responsif tanpa ketergantungan CDN atau proses build Node.js.
- 10 skema awal, 53 section, **619 field**, dan **210 aturan dokumen**.
- Form dinamis per skema, conditional field/document, autosave, dan snapshot versi form.
- Review Admin, revisi per field/dokumen, penutupan item revisi, dan audit trail.
- Invoice dan pembayaran bertahap dengan status invoice yang terpisah dari milestone.
- Penugasan auditor per order/tahap, Stage 1, Stage 2, QMS/lapangan, temuan, dan Corrective Action.
- Draft sertifikat, preview token ber-watermark, final certificate dengan password dan expiry.
- Generator PDF Tinjauan LSSM, ISPO, dan SNI/System 5.
- Public tracking nomor order yang tidak membocorkan dokumen atau data sensitif.
- Surveillance Planner yang deterministik, dapat diaudit, dan dapat dikoreksi Tim Teknis.
- Import master produk SNI dari CSV/XLSX.
- Backup database dan private files.

## Skema yang tersedia

1. SNI / LSPro — Sertifikasi Produk System 5
2. ISPO — Pekebun/Koperasi/Gapoktan/Poktan
3. ISPO — Perusahaan Perkebunan
4. ISO 9001 — Sistem Manajemen Mutu
5. ISO/IEC 27001 — Sistem Manajemen Keamanan Informasi
6. ISO/IEC 20000-1 — Sistem Manajemen Layanan TI
7. ISO 37001 — Sistem Manajemen Anti Penyuapan
8. ISO 37301 — Sistem Manajemen Kepatuhan
9. ISO 22000 — Sistem Manajemen Keamanan Pangan
10. HACCP

## Role

- **Klien:** permohonan, dokumen, revisi, Corrective Action, status, draft, dan sertifikat.
- **Admin Permohonan:** review, revisi spesifik, keputusan, nomor order, PDF tinjauan, dan penugasan auditor.
- **Finance:** invoice, milestone pembayaran, verifikasi, dan payment gate.
- **Auditor:** hanya order yang ditugaskan; Stage 1/2/QMS, temuan, serta review Corrective Action.
- **Tim Teknis:** draft, link preview, sertifikat final, link/password/expiry, log akses, dan surveillance.
- **Superadmin:** master skema/form, produk SNI, user/role, audit trail, dan akses lintas modul.

## Instalasi cepat

```bash
cp .env.example .env
# Edit APP_URL, DB_*, MAIL_*, dan akun GIS_ADMIN_* pada .env
php tools/preflight.php
php artisan key:generate
php artisan gis:install --force
php artisan optimize
```

Document root web server harus diarahkan ke:

```text
/path/aplikasi/public
```

Panduan lengkap tersedia di [INSTALLATION.md](INSTALLATION.md).

## Instalasi demo untuk UAT

Gunakan hanya pada server pengujian:

```bash
php artisan gis:install --fresh --demo --force
```

Semua akun demo memakai password:

```text
GisCert!2026Demo
```

| Role | Email |
|---|---|
| Superadmin | `superadmin@giscert.test` |
| Admin Permohonan | `admin@giscert.test` |
| Finance | `finance@giscert.test` |
| Auditor | `auditor@giscert.test` |
| Tim Teknis | `technical@giscert.test` |
| Klien | `client@giscert.test` |

Hapus akun demo sebelum production.

## Perintah operasional

```bash
php artisan gis:install --force
php artisan gis:import-sni-products /path/produk-sni.xlsx
php artisan gis:generate-review ID_APLIKASI
php artisan gis:weekly-backup
php artisan test
```

## Database

Pilihan yang direkomendasikan adalah migration dan seeder Laravel. Untuk kebutuhan inspeksi DBA tersedia juga:

```text
database/schema/giscert_certification_portal.sql
```

File SQL tersebut adalah schema terpisah dan tidak menyentuh database website utama.

## Generator PDF

Contoh hasil generator ada di:

```text
docs/samples/sample_tinjauan_lssm.pdf
```

Template menggunakan snapshot data pada saat generate, versi dokumen terakhir, status kajian Admin/Auditor, nomor order, tanggal bisnis, dan nama penandatangan. Setiap hasil PDF memiliki checksum dan nomor versi.

Untuk penerbitan resmi, lakukan UAT visual terhadap master blank form GIS yang berlaku pada tanggal rilis. Logo, kode revisi, margin, blok tanda tangan, dan aturan page-break dapat disesuaikan di `app/Services/ReviewPdfService.php` tanpa mengubah data transaksi.

## Dokumen penting

- [INSTALLATION.md](INSTALLATION.md)
- [ROLE_PERMISSION_MATRIX.md](ROLE_PERMISSION_MATRIX.md)
- [SOURCE_DOCUMENT_MAPPING.md](SOURCE_DOCUMENT_MAPPING.md)
- [SECURITY_AND_OPERATIONS.md](SECURITY_AND_OPERATIONS.md)
- [ACCEPTANCE_TESTS.md](ACCEPTANCE_TESTS.md)
- [docs/BUILD_VERIFICATION.md](docs/BUILD_VERIFICATION.md)

## Prinsip implementasi

- Form lama tidak disalin mentah menjadi satu halaman besar.
- Setiap skema memiliki katalog field dan dokumen sendiri.
- Perubahan master form membuat versi baru; permohonan lama tetap memakai snapshot versi awalnya.
- History status, tanggal aksi, nomor order, file, dan keputusan bersifat append-oriented melalui audit trail.
- Penyimpanan dokumen berada di private storage dan hanya dilayani melalui controller terotorisasi.
- “Surveillance AI” tidak diklaim sebagai machine learning. Implementasinya adalah rule-assisted planner yang transparan, reproducible, dan dapat diaudit; keputusan final tetap milik personel GIS.
