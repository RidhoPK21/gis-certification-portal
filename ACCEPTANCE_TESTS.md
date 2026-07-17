# Acceptance Test / UAT

Gunakan database UAT terpisah dan jalankan:

```bash
php artisan gis:install --fresh --demo --force
```

## A. Portal publik

1. Buka landing page.
2. Masukkan nomor order yang salah; sistem tidak membocorkan apakah format hampir benar.
3. Masukkan nomor demo `001/LSSM-GIS/VII/2026`.
4. Pastikan hanya nomor order, skema, label status, tanggal submit ringkas, dan timeline generik yang tampil.
5. Pastikan nama perusahaan, alamat, file, invoice, temuan, dan sertifikat tidak tampil.

## B. Klien

1. Login sebagai Klien.
2. Pilih tiap skema dan pastikan form tidak bercampur dengan skema lain.
3. Uji autosave dan progress kelengkapan.
4. Uji conditional document, misalnya importir SNI atau transfer/resertifikasi.
5. Upload file valid dan file ekstensi/MIME salah.
6. Submit tanpa field/dokumen wajib; harus ditolak.
7. Submit lengkap; nomor order dan status Admin Review terbentuk.

## C. Revisi Admin

1. Login Admin Permohonan.
2. Pilih satu field dan satu dokumen untuk revisi.
3. Pastikan notifikasi klien mengarah ke form dan item target.
4. Klien upload versi baru; versi lama tetap ada.
5. Admin verifikasi dan klik “Tandai Selesai” per item.
6. Pastikan approval ditolak bila item masih open/submitted.

## D. PDF tinjauan

1. Simpan review administrasi dan teknis.
2. Generate PDF.
3. Periksa identitas, nomor/tanggal order, checklist, hasil kajian, catatan, keputusan, peninjau, dan page-break.
4. Generate ulang setelah perubahan; versi PDF harus bertambah dan PDF lama tetap tersedia.
5. Cocokkan visual dengan form resmi GIS yang berlaku.

## E. Finance

1. Terbitkan invoice dan download sebagai Finance/Klien.
2. Catat pembayaran pending; jangan dihitung sebagai terverifikasi.
3. Catat tahap 1 verified; status menjadi partial bila belum lunas.
4. Catat tahap berikutnya hingga jumlah mencapai invoice; status menjadi paid.
5. Pastikan satu pembayaran tidak dihitung dua kali.

## F. Auditor

1. Pastikan Auditor tidak melihat order tanpa assignment.
2. Admin menugaskan auditor untuk `all` atau tahap tertentu.
3. Auditor membuka order dan upload Stage 1/2/QMS.
4. Uji skip pada skema yang mengizinkan dan menolak skip pada skema wajib.
5. Download laporan hanya dari akun berwenang.
6. Buat temuan dan tenggat.

## G. Corrective Action

1. Klien mengirim root cause, correction, corrective action, dan bukti.
2. Auditor memberi keputusan Revisi; status masuk corrective revision.
3. Klien mengirim revisi; status kembali untuk review Auditor.
4. Auditor menerima seluruh temuan; order pindah ke Certificate Review.

## H. Sertifikat

1. Tim Teknis tidak dapat upload draft sebelum Certificate Review.
2. Upload draft PDF dan generate link dengan expiry.
3. Buka preview, periksa watermark dan log akses.
4. Upload final, generate link/password.
5. Password salah harus ditolak dan dicatat.
6. Password benar mengunduh file dan membuat download log.
7. Revoke/expiry harus menghasilkan akses ditolak.

## I. Surveillance

1. Setelah final certificate, pastikan planning dibuat dari tanggal terbit/parameter.
2. Periksa formula version dan calculation snapshot di database/audit.
3. Tim Teknis mengubah scheduled/actual date dan status.
4. Klien hanya melihat field yang memiliki nilai relevan.

## J. Keamanan dan operasional

1. Coba akses file private dengan URL langsung; harus gagal.
2. Coba route role lain; harus 403.
3. Uji CSRF, rate limit, session regeneration, password change.
4. Jalankan backup dan lakukan restore test di server terpisah.
5. Jalankan `php artisan test` pada server target.
