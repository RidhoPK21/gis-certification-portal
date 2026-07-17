# Security & Operations

## Kontrol yang sudah diterapkan

- Session authentication Laravel dan password hashing.
- RBAC per route, ownership check untuk data klien, dan assignment check untuk Auditor.
- CSRF pada seluruh form write action.
- Rate limit login, registrasi, public tracking, preview stream, dan download final.
- Private filesystem untuk dokumen, laporan, invoice, PDF hasil generate, draft, dan final certificate.
- Validasi extension, MIME, ukuran, nama file acak, dan checksum SHA-256.
- Versioning dokumen permohonan; file lama diarsipkan, bukan ditimpa.
- Signed random token yang disimpan dalam bentuk hash, expiry, revoke, password final yang di-hash, dan access log.
- Security headers: CSP, `nosniff`, same-origin frame, Referrer Policy, Permissions Policy.
- Audit trail untuk keputusan, status, form, role, nomor order, file, link, dan surveillance.
- Snapshot form per permohonan dan snapshot source data per PDF.

## Batas realistis preview draft

Aplikasi menghilangkan tombol download, menyajikan stream inline, memakai token kedaluwarsa, watermark identitas/order/waktu, menonaktifkan beberapa interaksi browser, dan mencatat akses. Browser tidak dapat menjamin pencegahan screenshot 100%. Pengguna masih dapat memakai fungsi sistem operasi atau perangkat lain.

## Hardening production

- Wajib HTTPS dan HSTS di reverse proxy/web server.
- `APP_DEBUG=false` dan log level `warning`/`error`.
- Gunakan password database dan SMTP yang berbeda dari website utama.
- Batasi akses database hanya dari host aplikasi.
- Aktifkan OPcache.
- Terapkan antivirus/malware scanning pada upload melalui ClamAV atau service keamanan hosting bila tersedia.
- Simpan backup off-site dan lakukan restore drill.
- Rotasi akun staf yang keluar, revoke link aktif, dan review audit trail berkala.
- Tetapkan retention policy dokumen sesuai kebijakan GIS dan regulasi.
- Integrasi CAPTCHA/WAF dapat ditambahkan pada public tracking bila terjadi enumerasi atau abuse.

## Surveillance Planner

Planner menyimpan:

- tanggal dasar sertifikat,
- interval bulan,
- lead time,
- nomor siklus,
- versi formula,
- snapshot parameter,
- user yang membuat/mengubah,
- planned/scheduled/actual date.

Dengan demikian hasil dapat direproduksi dan diperiksa. Jadwal resmi tetap harus dikonfirmasi personel GIS; kalkulator bukan pengganti keputusan sertifikasi.

## Insiden dan pemulihan

1. Nonaktifkan aplikasi dengan `php artisan down`.
2. Simpan log, audit trail, dan backup terbaru tanpa mengubah bukti.
3. Rotasi credential `.env`, database, SMTP, dan akun terdampak.
4. Revoke link sertifikat/draft aktif yang berisiko.
5. Restore pada environment terpisah dan verifikasi checksum/file.
6. Setelah akar masalah ditutup, jalankan migration, cache ulang, UAT singkat, lalu `php artisan up`.
