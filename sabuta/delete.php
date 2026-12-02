<?php
include('config/config.php'); // Pastikan file koneksi database benar

// Cek metode request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Metode tidak diizinkan"]);
    exit;
}

// Hapus semua data di tabel antrian
$query = "TRUNCATE TABLE antrian";
if (mysqli_query($conn, $query)) {
    echo json_encode(["status" => "success", "message" => "Semua data antrian berhasil dihapus"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus antrian"]);
}

mysqli_close($conn);
?>
