<?php

declare(strict_types=1);

use App\Services\ReviewPdfService;
use App\Support\SimplePdf;

require dirname(__DIR__).'/vendor/autoload.php';

$snapshot = [
    'application' => [
        'id' => 1,
        'order_number' => '013/LSSM-GIS/V/2026',
        'order_date' => '02/05/2026',
        'review_date' => '05/05/2026',
        'company_name' => 'PT CONTOH SISTEM MANAJEMEN',
        'contact_email' => 'mutu@example.test',
        'status' => 'application_approved',
    ],
    'scheme' => [
        'code' => 'ISO9001',
        'name' => 'ISO 9001 - Sistem Manajemen Mutu',
        'standard' => 'ISO 9001:2015',
        'review_template' => 'lssm',
    ],
    'values' => [
        'company_address' => 'Gedung Contoh Lantai 5, Jalan Sertifikasi No. 10, Jakarta, Indonesia',
        'industry_scope' => 'Jasa teknologi informasi dan pengolahan data',
        'iaf_code' => 'IAF 33 / IAF 35',
        'certification_scope' => 'Penyediaan, pengoperasian, dan pemeliharaan layanan teknologi informasi untuk pelanggan korporasi.',
        'certification_type' => 'Sertifikasi Awal',
        'site_type' => 'Single Site',
        'audit_type' => 'Single Audit',
        'scope_review_result' => 'Sesuai',
        'audit_capability' => 'Dapat',
        'audit_mandays' => 'Stage 1: 2 mandays; Stage 2: 4 mandays',
        'required_auditor_competence' => 'Auditor berpengalaman pada ISO 9001:2015 dan sektor teknologi informasi.',
        'specific_auditor_competence' => 'Pemahaman proses service desk, pengembangan perangkat lunak, dan pengelolaan layanan TI.',
        'assigned_auditor_team' => "1. Lead Auditor Contoh\n2. Auditor Contoh\n3. Tenaga Ahli Contoh",
        'assigned_panelists' => "1. Panelis Teknis Contoh\n2. Panelis Mutu Contoh",
    ],
    'documents' => [
        ['code'=>'akta','name'=>'Akta Pendirian dan Perubahan Perusahaan','group'=>'administration','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Sesuai'],
        ['code'=>'nib','name'=>'Nomor Induk Berusaha (NIB)','group'=>'administration','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Berlaku'],
        ['code'=>'application_letter','name'=>'Surat Permohonan Sertifikasi Sistem Manajemen','group'=>'administration','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Sesuai'],
        ['code'=>'application_form','name'=>'Form Aplikasi Permohonan Sertifikasi yang telah terisi','group'=>'administration','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Lengkap'],
        ['code'=>'organization_structure','name'=>'Struktur Organisasi Perusahaan','group'=>'administration','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Sesuai'],
        ['code'=>'qms_scope','name'=>'Ruang Lingkup Sistem Manajemen Mutu','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Sesuai'],
        ['code'=>'quality_policy','name'=>'Kebijakan Mutu','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Disahkan pimpinan'],
        ['code'=>'quality_objectives','name'=>'Sasaran Mutu','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Terukur'],
        ['code'=>'process_map','name'=>'Peta Proses / Business Process Map','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Mencakup proses utama dan pendukung'],
        ['code'=>'internal_audit','name'=>'Program dan Hasil Audit Internal','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Audit terakhir April 2026'],
        ['code'=>'management_review','name'=>'Hasil Tinjauan Manajemen','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Tinjauan terakhir April 2026'],
        ['code'=>'corrective_action','name'=>'Bukti Penanganan Ketidaksesuaian dan Tindakan Korektif','group'=>'technical','presence'=>'Ada','review_status'=>'sufficient','notes'=>'Ditutup efektif'],
    ],
    'administration_review' => [
        'status' => 'approved',
        'notes' => "Seluruh dokumen administrasi telah tersedia dan dinyatakan cukup.\nPermohonan dapat dilanjutkan ke tinjauan teknis.",
        'action_date' => '2026-05-05',
        'signed_name' => 'Admin Permohonan GIS',
    ],
    'technical_review' => [
        'status' => 'approved',
        'notes' => "Ruang lingkup sesuai dengan kompetensi LSSM.\nSumber daya auditor dan jadwal audit tersedia.",
        'action_date' => '2026-05-05',
        'signed_name' => 'Peninjau Teknis GIS',
    ],
    'audit_stages' => [],
];

$pdf = new SimplePdf(34);
$reflection = new ReflectionClass(ReviewPdfService::class);
$service = $reflection->newInstanceWithoutConstructor();
$method = $reflection->getMethod('renderLssm');
$method->setAccessible(true);
$method->invoke($service, $pdf, $snapshot);

$output = dirname(__DIR__).'/docs/samples/sample_tinjauan_lssm.pdf';
$pdf->save($output);
fwrite(STDOUT, "Generated {$output}\n");
