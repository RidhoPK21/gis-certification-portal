# Matriks Role, Menu, dan Tugas Eksekusi

| Tahap/Modul | Klien | Admin Permohonan | Finance | Auditor | Tim Teknis | Superadmin |
|---|---|---|---|---|---|---|
| Registrasi & profil | Kelola akun/perusahaan sendiri | Lihat pada detail order | — | — | — | Kelola status user dan role |
| Permohonan baru | Pilih skema, isi wizard, autosave | — | — | — | — | Kelola skema, section, field, opsi, dokumen |
| Submit | Validasi field dan dokumen wajib | Menerima antrean | — | — | — | Akses penuh |
| Review administrasi | Melihat hasil kajian | Kajian Ada/Tidak Ada, Cukup/Belum Cukup, catatan | — | — | — | Akses penuh |
| Revisi | Memperbaiki hanya item yang diminta dan upload versi baru | Memilih field/dokumen spesifik, memberi catatan/tenggat, menutup item setelah diverifikasi | — | — | — | Akses penuh |
| Keputusan permohonan | Melihat hasil | Setujui/Tolak, edit nomor/tanggal dengan alasan, generate PDF | — | — | — | Akses penuh |
| Penugasan auditor | — | Menentukan auditor, LA/A/TA, dan tahap | — | Hanya menerima order yang ditugaskan | — | Akses penuh |
| Invoice | Melihat status dan download invoice | Monitoring detail order | Terbitkan/update invoice | — | — | Akses penuh |
| Pembayaran | Melihat milestone/status | Monitoring | Catat bukti, verifikasi, tahap 1/2/3, lunas | — | — | Akses penuh |
| Stage 1/2 | Melihat timeline | Monitoring | — | Upload/approve/revisi/skip jika konfigurasi mengizinkan | — | Akses penuh |
| QMS/lapangan | Melihat timeline | Monitoring | — | Tanggal, mandays, tim, laporan, ringkasan | — | Akses penuh |
| Temuan | Melihat temuan milik order | Monitoring | — | Membuat temuan, jenis, klausul, tenggat | — | Akses penuh |
| Corrective Action | Root cause, correction, action, evidence, revisi | Monitoring | — | Cukup/Belum Cukup/Revisi/Diterima | — | Akses penuh |
| Draft sertifikat | Preview melalui token | Monitoring | — | — | Upload versi, link preview, expiry, revoke | Akses penuh |
| Sertifikat final | Download dengan link/password valid | Monitoring | — | — | Upload, nomor sertifikat, link, password, expiry | Akses penuh |
| Surveillance | Melihat planning/jadwal/aktual | Monitoring | — | Pelaksanaan mengikuti penugasan operasional | Konfirmasi jadwal, aktual, status | Konfigurasi dan akses penuh |
| Audit trail | Riwayat order sendiri | Riwayat order terkait | Aktivitas Finance | Aktivitas order ditugaskan | Aktivitas sertifikat | Seluruh audit trail |

## Aturan lintas role

1. Auditor biasa tidak dapat membuka order yang belum memiliki record `audit_assignments` untuk dirinya.
2. Superadmin dapat melewati pembatas assignment untuk fungsi pengawasan dan pemulihan operasional.
3. Admin tidak dapat menyetujui permohonan selama item revisi masih `open` atau `submitted`.
4. Klien tidak dapat mengubah form setelah submit, kecuali status berada pada siklus revisi.
5. File tidak diakses dari public storage; setiap download melewati pemeriksaan role/ownership.
6. Tanggal bisnis (`action_date`) dan waktu sistem (`created_at`/`system_recorded_at`) disimpan terpisah.
7. Password link sertifikat final hanya ditampilkan sekali dan disimpan sebagai hash.
