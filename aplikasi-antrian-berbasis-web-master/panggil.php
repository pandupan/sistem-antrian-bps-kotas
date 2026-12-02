<?php
include('layouts/_header.php'); // Mengimpor file header yang berisi navigasi dan tampilan awal
include('config/config.php'); // Menghubungkan ke database

// Mengambil parameter "loket" dari URL, jika tidak ada default ke 1
$loket = isset($_GET['loket']) ? intval($_GET['loket']) : 1;
$loket_tujuan = ($loket == 1) ? 2 : 1; // Menentukan loket tujuan jika berpindah loket
?>

<main class="flex-shrink-0">
    <div class="container pt-4">
        <!-- Header untuk informasi loket dan navigasi -->
        <div class="d-flex flex-column flex-md-row px-4 py-3 mb-4 bg-white rounded-2 shadow-sm border">
            <div class="d-flex align-items-center me-md-auto">
                <i class="bi bi-mic-fill text-danger me-3 fs-3"></i>
                <h1 class="h5 pt-2 text-primary">Panggilan Antrian (Loket <?= $loket ?>)</h1>
            </div>
            <div class="ms-5 ms-md-0 pt-md-3 pb-md-0">
                <nav>
                    <a href="index.php" class="btn btn-primary btn-sm me-2 shadow-sm">
                        <i class="bi bi-house-door-fill"></i> Home</a>
                    <a href="panggil.php?loket=<?= $loket_tujuan ?>" class="btn btn-danger btn-sm me-2 shadow-sm">
                        <i class="bi bi-arrow-left-right"></i> Pindah Loket <?= $loket_tujuan ?></a>
                    <button class="btn btn-warning btn-sm shadow-sm" onclick="deleteData()">
                        <i class="bi bi-trash"></i> Hapus Database</button>
                </nav>
            </div>
        </div>
        <!-- Statistik antrian dalam bentuk kartu -->
        <div class="row text-center">
            <?php
            $cards = [
                ["id" => "jumlah-antrian", "icon" => "bi-people", "color" => "text-warning", "text" => "Jumlah Antrian"],
                ["id" => "antrian-sekarang", "icon" => "bi-person-check", "color" => "text-primary", "text" => "Antrian Sekarang"],
                ["id" => "antrian-selanjutnya", "icon" => "bi-person-plus", "color" => "text-success", "text" => "Antrian Selanjutnya"],
                ["id" => "sisa-antrian", "icon" => "bi-person", "color" => "text-danger", "text" => "Sisa Antrian"]
            ];
            foreach ($cards as $card) {
                echo "<div class='col-md-3 mb-3'>
                        <div class='card shadow-sm border-0 hover-effect'>
                            <div class='card-body'>
                                <i class='bi {$card['icon']} {$card['color']} display-6'></i>
                                <h4 id='{$card['id']}' class='mt-2 fw-bold'>0</h4>
                                <p class='text-muted'>{$card['text']}</p>
                            </div>
                        </div>
                    </div>";
            }
            ?>
        </div>
        <!-- Tabel antrian -->
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabel-antrian" class="table table-bordered table-hover text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Nomor Antrian</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    /* Styling untuk background dan efek hover */
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    }

    .hover-effect {
        transition: transform 0.3s ease-in-out;
    }

    .hover-effect:hover {
        transform: scale(1.05);
    }
</style>

<?php
include('layouts/_footer.php'); // Mengimpor file footer yang berisi penutup HTML dan script tambahan
?>