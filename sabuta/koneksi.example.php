<?php
require_once __DIR__ . '/vendor/autoload.php';

// Salin file ini menjadi koneksi.php, lalu atur nilai lokal.
$koneksi = mysqli_connect(
    'localhost',
    'your_mysql_user',
    'your_mysql_password',
    '3278_sabuta'
);

if (!$koneksi) {
    error_log('SABUTA database connection failed: ' . mysqli_connect_error());
    die('Koneksi database SABUTA gagal. Periksa konfigurasi lokal.');
}
