<?php
// Salin file ini menjadi koneksi.php, lalu atur nilai lokal.
$host = 'localhost';
$username = 'your_mysql_user';
$password = 'your_mysql_password';
$database = '3278_sabuta';

$koneksi = mysqli_connect($host, $username, $password, $database);

if (mysqli_connect_errno()) {
    error_log('SAKUMIT database connection failed: ' . mysqli_connect_error());
    die('Koneksi database SAKUMIT gagal. Periksa konfigurasi lokal.');
}
