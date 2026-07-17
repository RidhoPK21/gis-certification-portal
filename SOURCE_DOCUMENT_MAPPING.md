# Pemetaan Dokumen Sumber ke Implementasi

Katalog form tidak dibuat hanya dari ringkasan kebutuhan. Struktur source lama, dokumen spesifikasi, form aplikasi, persyaratan, dan contoh tinjauan dipakai untuk memisahkan field umum, field teknis, dokumen wajib, aturan conditional, serta output PDF.

## Dokumen baseline utama

- `GIS_Dokumen_Spesifikasi_Lengkap_Aplikasi_Permohonan_Sertifikasi (1).pdf`
- `FrO. 7201 Form Aplikasi Permohonan ISPO untuk Pekebun.docx`
- `FrO. 7202 Form Aplikasi Permohonan ISPO Perusahaan Perkebunan.docx`
- `FrM.9101-Tinjauan Permohonan Sertifikasi-Rev.7.pdf`
- `FrO. 7201-Tinjauan Permohonan Sertifikasi ISPO Rev 1.pdf`
- Source lama website dan database SQL untuk memahami route, role portal proses, data permohonan, dan pola status yang telah ada.

## Form LSSM

Dokumen yang diperiksa per skema mencakup kombinasi berikut:

- `FrM.9100-Permohonan Sertifikasi Manajemen[1].doc`
- `FrM.9102-PKS.docx`
- `FrM.9104-_Formulir_aplikasi_Sertifikasi - rev.docx`
- Dokumen persyaratan khusus ISO 9001, ISO 20000-1, ISO 22000, ISO 27001, ISO 37001, ISO 37301, dan HACCP.
- `FrM.9114-Tinjauan Permohonan Sertifikasi LSSMKP-LSSHACCP.doc` untuk ISO 22000/HACCP.
- `FrM.9101-Tinjauan Permohonan LSSMK.doc` untuk ISO 37301.
- Contoh tinjauan ISO 37001 yang telah terisi sebagai referensi data teknis dan keputusan.

Hasil implementasi:

- Identitas organisasi dan PIC.
- Site, jumlah karyawan, shift, proses, outsourcing, dan ruang lingkup.
- Tipe sertifikasi dan informasi sertifikat sebelumnya.
- Internal audit, management review, implementasi sistem, consultant, dan regulasi.
- Field khusus QMS, ISMS, SMS, ABMS, CMS, FSMS, dan HACCP.
- Dokumen administrasi dan teknis dipisahkan melalui `review_group`.

## Form SNI/System 5

Dokumen yang diperiksa:

- `002 Persyaratan Pengajuan SNI IMPORT (Bahasa).pdf`
- `003 Persyaratan Pengajuan SNI LOKAL (General).pdf`
- `Fr.7200 Permohonan Sertifikasi Produk-Umum-Rev 2.doc`
- `Fr.7201 Tinjauan Permohonan System 5-Rev 4.doc`
- `Fr.7204 Informasi Produsen .doc`
- `Fr.7205-Pengendalian Mutu Bahan Baku.doc`
- `Fr.7206-Pengendalian Mutu Produk.doc`
- `Fr.7207-Pengendalian Proses Produksi.doc`
- `Fr.7208-Peralatan Produksi.doc`
- `Fr.7209-peralatan inspeksi - pengujian.doc`
- `SURAT PERNYATAAN JAMINAN PROSES SERTIFIKASI (9).docx`

Hasil implementasi:

- Data pemohon, produk, tipe/kategori, standar SNI, merek, produsen, sampling, importir/shipper.
- Master produk SNI dan importer CSV/XLSX.
- Dokumen importir muncul conditional berdasarkan jenis pemohon.
- Checklist tinjauan System 5 dan blok pengoleksi, peninjau, serta klien.

## Form ISPO Pekebun

Pemetaan mencakup:

- Informasi koperasi/gapoktan/poktan.
- Jumlah karyawan dan personel Sistem Kendali Internal.
- Tipe sertifikasi, kebun, pemasok, time-bound plan, dan pola kemitraan.
- Legalitas badan hukum, STDB, tanah, ITUBP, izin usaha, dan ICS.
- Lokasi kebun, GPS, penggunaan lahan, sumber bahan baku, skema petani, waktu tanam, TM/TBM, tanah dan iklim.
- Pernyataan kebenaran data dan penandatangan.

## Form ISPO Perusahaan Perkebunan

Pemetaan mencakup seluruh area Pekebun ditambah:

- Karyawan kantor, kebun, dan PKS.
- Shift dan sistem operasional.
- Auditor internal serta bukti kompetensi.
- APL/Hutan Konversi/HPK/Ulayat, NIB/RBA, dan persetujuan lingkungan.
- Kebun inti, pabrik, kapasitas olah, TBS, CPO, kernel, PKO, ekstraksi, dan bagan alir produksi.

## Template PDF

`ReviewPdfService` memilih template berdasarkan `review_template` skema:

- `lssm` — struktur FrM.9101: identitas, Administrasi, Teknis, mandays, kompetensi, auditor, panelis, keputusan.
- `ispo` — identitas kebun/pabrik, kelas/luas, checklist dokumen, mandays, tim, panelis, keputusan.
- `sni` — identitas pemohon/produk/shipper/sampling, checklist System 5, kesimpulan, blok para pihak.

PDF final selalu memakai snapshot data dan versi file terbaru yang disetujui. Riwayat versi lama tetap ada di database dan private storage.

## Keputusan analisis yang tidak disalin mentah

- Milestone pembayaran dipisahkan dari status pelunasan.
- Stage 1/2 tidak dibuat opsional global; konfigurasi berasal dari workflow skema.
- Master form berversi agar perubahan field tidak mengubah arti permohonan lama.
- Public tracking tidak menampilkan nama perusahaan, alamat, invoice, temuan, atau file.
- Formula Surveillance dibuat transparan dan audit-able; istilah AI tidak digunakan untuk menyamarkan kalkulasi deterministik.
