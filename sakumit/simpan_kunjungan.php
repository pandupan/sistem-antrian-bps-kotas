<?php
include 'koneksi.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $nik = isset($_POST['nik']) ? mysqli_real_escape_string($koneksi, $_POST['nik']) : '';
    $nama = isset($_POST['nama']) ? mysqli_real_escape_string($koneksi, $_POST['nama']) : '';
    $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($koneksi, $_POST['alamat']) : '';
    $nohp = isset($_POST['nohp']) ? mysqli_real_escape_string($koneksi, $_POST['nohp']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($koneksi, $_POST['email']) : '';
    $keperluan = isset($_POST['keperluan']) ? mysqli_real_escape_string($koneksi, $_POST['keperluan']) : '';
    $foto = isset($_POST['foto']) ? $_POST['foto'] : 'tidak ada';
    
    // Validate required fields
    if (empty($nik) || empty($nama)) {
        echo json_encode(['status' => 'error', 'message' => 'NIK dan Nama harus diisi']);
        exit;
    }
    
    // Check if mitra table exists
    $check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'mitra'");
    
    if (mysqli_num_rows($check_table) == 0) {
        // Create mitra table if it doesn't exist
        $create_mitra_table = "CREATE TABLE IF NOT EXISTS `mitra` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nik` varchar(20) NOT NULL,
            `nama` varchar(100) NOT NULL,
            `alamat` text DEFAULT NULL,
            `nohp` varchar(15) DEFAULT NULL,
            `email` varchar(100) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `nik` (`nik`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        if (!mysqli_query($koneksi, $create_mitra_table)) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal membuat tabel mitra: ' . mysqli_error($koneksi)]);
            exit;
        }
    }
    
    // Check if kunjungan_mitra table exists
    $check_kunjungan_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'kunjungan_mitra'");
    
    if (mysqli_num_rows($check_kunjungan_table) == 0) {
        // Create kunjungan_mitra table if it doesn't exist
        $create_kunjungan_table = "CREATE TABLE IF NOT EXISTS `kunjungan_mitra` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nik` varchar(20) NOT NULL,
            `keperluan` varchar(100) NOT NULL,
            `tanggal` datetime NOT NULL,
            `foto` text DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        if (!mysqli_query($koneksi, $create_kunjungan_table)) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal membuat tabel kunjungan_mitra: ' . mysqli_error($koneksi)]);
            exit;
        }
    }
    
    // Check if mitra exists
    $check_mitra = mysqli_query($koneksi, "SELECT * FROM mitra WHERE nik = '$nik'");
    
    if (mysqli_num_rows($check_mitra) > 0) {
        // Update existing mitra
        $update_mitra = "UPDATE mitra SET 
            nama = '$nama',
            alamat = '$alamat',
            nohp = '$nohp',
            email = '$email'
            WHERE nik = '$nik'";
        
        if (!mysqli_query($koneksi, $update_mitra)) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data mitra: ' . mysqli_error($koneksi)]);
            exit;
        }
    } else {
        // Insert new mitra
        $insert_mitra = "INSERT INTO mitra (nik, nama, alamat, nohp, email) 
            VALUES ('$nik', '$nama', '$alamat', '$nohp', '$email')";
        
        if (!mysqli_query($koneksi, $insert_mitra)) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data mitra: ' . mysqli_error($koneksi)]);
            exit;
        }
    }
    
    // Insert visit record
    $tanggal = date('Y-m-d H:i:s');
    $insert_kunjungan = "INSERT INTO kunjungan_mitra (nik, keperluan, tanggal, foto) 
        VALUES ('$nik', '$keperluan', '$tanggal', '$foto')";
    
    if (mysqli_query($koneksi, $insert_kunjungan)) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil disimpan']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data kunjungan: ' . mysqli_error($koneksi)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid']);
}
?>