# Release Notes — 16 Juli 2026

Paket aplikasi Laravel mandiri untuk portal permohonan sertifikasi dan workflow internal GIS.

- Database terpisah dari website utama.
- Katalog awal: 10 skema, 53 section, 619 field, dan 210 aturan dokumen.
- Role: Klien, Admin Permohonan, Finance, Auditor, Tim Teknis, dan Superadmin.
- Generator PDF tinjauan LSSM, ISPO, serta SNI/System 5.
- Vendor Laravel disertakan agar paket dapat diunggah sebagai satu ZIP.
- File `.env` tidak disertakan demi keamanan; salin `.env.example` saat instalasi.
- Wajib menjalankan preflight dan UAT pada server dengan ekstensi PHP yang lengkap.
