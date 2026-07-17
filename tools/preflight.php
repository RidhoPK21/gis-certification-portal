<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$requiredExtensions = [
    'ctype', 'curl', 'dom', 'fileinfo', 'json', 'libxml', 'mbstring',
    'openssl', 'pdo', 'pdo_mysql', 'session', 'simplexml', 'tokenizer', 'zip',
];
$optionalExtensions = ['bcmath', 'intl', 'opcache'];
$errors = [];
$warnings = [];

if (PHP_VERSION_ID < 80200) {
    $errors[] = 'PHP 8.2 atau lebih baru diperlukan. Versi aktif: '.PHP_VERSION;
}
foreach ($requiredExtensions as $extension) {
    if (!extension_loaded($extension)) {
        $errors[] = 'Ekstensi PHP wajib belum aktif: '.$extension;
    }
}
foreach ($optionalExtensions as $extension) {
    if (!extension_loaded($extension)) {
        $warnings[] = 'Ekstensi PHP yang disarankan belum aktif: '.$extension;
    }
}
foreach (['storage', 'storage/framework', 'storage/logs', 'storage/app/private', 'bootstrap/cache'] as $relative) {
    $path = $root.'/'.$relative;
    if (!is_dir($path)) {
        $errors[] = 'Direktori tidak ditemukan: '.$relative;
    } elseif (!is_writable($path)) {
        $errors[] = 'Direktori tidak writable: '.$relative;
    }
}
foreach (['artisan', 'vendor/autoload.php', '.env.example', 'database/seeders/data/schemes.json'] as $relative) {
    if (!is_file($root.'/'.$relative)) {
        $errors[] = 'File paket tidak ditemukan: '.$relative;
    }
}

echo "GIS Certification Portal - Preflight\n";
echo "PHP: ".PHP_VERSION."\n";
echo "PDO drivers: ".(PDO::getAvailableDrivers() ? implode(', ', PDO::getAvailableDrivers()) : 'tidak ada')."\n\n";
foreach ($warnings as $warning) {
    echo "[WARN] {$warning}\n";
}
foreach ($errors as $error) {
    echo "[FAIL] {$error}\n";
}
if (!$errors) {
    echo "[OK] Server memenuhi kebutuhan minimum aplikasi.\n";
    exit(0);
}
echo "\nPerbaiki item FAIL sebelum menjalankan instalasi.\n";
exit(1);
