<?php
include 'koneksi.php';

// Check if NIK parameter exists
if (isset($_POST['nik'])) {
    // Sanitize the input to prevent SQL injection
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);

    // First check if the 'mitra' table exists
    $table_check_query = "SHOW TABLES LIKE 'mitra'";
    $table_check_result = mysqli_query($koneksi, $table_check_query);

    if (mysqli_num_rows($table_check_result) == 0) {
        // Table doesn't exist, create it
        $create_table_query = "CREATE TABLE IF NOT EXISTS `mitra` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `nik` varchar(20) NOT NULL,
                `nama` varchar(100) NOT NULL,
                `alamat` text DEFAULT NULL,
                `nohp` varchar(15) DEFAULT NULL,
                `email` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `nik` (`nik`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        if (!mysqli_query($koneksi, $create_table_query)) {
            echo "<div class='alert alert-danger'>Tidak dapat membuat tabel mitra. Error: " . mysqli_error($koneksi) . "</div>";
            exit;
        }

        // Table created, but no data yet - hanya menampilkan pesan
        echo "<div class='alert alert-warning'>Mitra dengan NIK " . $nik . " tidak terdaftar di database. Hubungi Admin untuk pendaftaran.</div>";
        exit;
    }

    // If we get here, the table exists, proceed with the query
    $query = "SELECT * FROM mitra WHERE nik = '$nik'";

    // Better error handling
    $data_cocok = mysqli_query($koneksi, $query);

    if (!$data_cocok) {
        echo "<div class='alert alert-danger'>Error in query: " . mysqli_error($koneksi) . "</div>";
        exit;
    }

    if (mysqli_num_rows($data_cocok) == 1) {
        $data = mysqli_fetch_assoc($data_cocok);
        echo '
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control form-control-sm" name="nama" id="nama" placeholder="' . $data['nama'] . '" value="' . $data['nama'] . '" required>
                <i style="font-size: smaller;"><span class="mt-1 text-danger">*&nbsp;Jika DATA TIDAK SESUAI Hubungi ADMIN</span></i>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" class="form-control form-control-sm" name="alamat" id="alamat" placeholder="' . $data['alamat'] . '" value="' . $data['alamat'] . '" required autocomplete="off">
                <i style="font-size: smaller;"><span class="text-danger mt-1">*&nbsp;Jika DATA TIDAK SESUAI Hubungi ADMIN</span></i>
            </div>
            <div class="form-group">
                <label>No Handphone</label>
                <input type="text" class="form-control form-control-sm" name="nohp" id="nohp" placeholder="' . $data['nohp'] . '" value="' . $data['nohp'] . '" required autocomplete="off">
                <i style="font-size: smaller;"><span class="text-danger mr-1">*&nbsp;Jika DATA TIDAK SESUAI Hubungi ADMIN</span></i>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control form-control-sm" name="email" id="validationCustom04" placeholder="' . $data['email'] . '" value="' . $data['email'] . '" required autocomplete="off">
                <i style="font-size: smaller;"><span class="text-danger mr-1">*&nbsp;Jika DATA TIDAK SESUAI Hubungi ADMIN</span></i>
            </div>
            <!-- Hidden input field for keperluan with a default value -->
            <input type="hidden" name="keperluan" id="keperluan" value="Kunjungan Mitra">
        ';
    } else {
        // NIK not found, only show a warning message without form fields
        echo '<div class="alert alert-warning">Mitra dengan NIK ' . $nik . ' tidak terdaftar di database. Hubungi Admin untuk pendaftaran.</div>';
    }
} else {
    echo "<div class='alert alert-danger'>NIK tidak diterima</div>";
}
?>