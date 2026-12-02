<?php
include 'config/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jenis_antrian = $_POST['jenis_antrian'] ?? '';

    if (!empty($jenis_antrian)) {
        // Ambil nomor antrian terbaru dari database
        $query = "SELECT MAX(nomor_antrian) AS last_antrian FROM antrian WHERE jenis_antrian = '$jenis_antrian'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $nomor_antrian = ($row['last_antrian'] ?? 0) + 1;

        // Simpan ke database
        $insert_query = "INSERT INTO antrian (nomor_antrian, jenis_antrian) VALUES ('$nomor_antrian', '$jenis_antrian')";
        if (mysqli_query($conn, $insert_query)) {
            echo json_encode(["success" => true, "nomor_antrian" => $nomor_antrian]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal menyimpan ke database"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Jenis antrian tidak valid"]);
    }
}
?>
