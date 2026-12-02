<?php
include('layouts/_header.php');
include('config/config.php');
$loket = isset($_GET['loket']) ? $_GET['loket'] : NULL;

?>

<!--- Content ------------------------------->
<main class="flex-shrink-0">
    <div class="container pt-5">
        <div class="row justify-content-lg-center">
            <div class="col-lg-6 mb-4">
                <!-- <div class="px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
                    <div class="d-flex align-items-center me-md-auto">
                        <i class="bi-people-fill text-success me-3 fs-3"></i>
                        <h1 class="h5 pt-2">Nomor Antrian</h1>
                    </div>
                </div> -->

                <div class="card border-0 shadow-lg">
                    <div class="card-body text-center d-grid p-5">
                        <div id="print" class="border border-dark rounded-2 py-2 mb-2">
                            <!-- <h5 class="text-center">BADAN PUSAT STATISTIK</h5>
                            <h5 class="text-center">KOTA TASIKMALAYA</h5> -->
                            <p class="text-center"> SELAMAT DATANG</p>
                            <center>
                                <img class="responsive" src="assets/img/PoStat5.png" alt="" style="width: 200px; height: 150px;">
                            </center>
                            <hr>
                            <h4 class="pt-4 text-center">NOMOR ANTRIAN</h4>
                            <!-- menampilkan informasi jumlah antrian -->
                            <h1 id="antrian" class="display-1 fw-bold text-black text-center lh-1 pb-2"></h1>
                            <!-- Tempat untuk menampilkan nama petugas yang melayani -->
                            <p id="nama-petugas" class="text-center fw-bold"></p>
                            <hr>
                            <p class="text-center">Silahkan tunggu sampai nomor anda dipanggil.</p>
                            <p class="text-center">BUDAYAKAN ANTRI DAN TERTIB!</p>
                        </div>
                        <!-- button pengambilan nomor antrian -->
                        <!-- <a id="insert" href="javascript:void(0)" class="btn btn-success btn-block rounded-pill fs-5 px-5 py-2 mb-2">
                            <i class="bi-person-plus fs-4 me-2"></i> Ambil Nomor
                        </a>
                        <hr>
                        <a onclick="printContent('print');" class="btn btn-success btn-block rounded-pill fs-5 px-5 py-2 mb-2">
                            <i class="bi-print fs-4 me-2"></i> Cetak Nomor
                        </a> -->
                    </div>
                </div>
            </div>
            <!--<div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center d-grid p-5">     -->
            <!-- button pengambilan nomor antrian -->
            <!-- <a id="insert" href="javascript:void(0)" class="btn btn-info btn-block rounded-pill fs-5 px-5 py-3 mb-2">
                            <i class="bi-journal fs-4 me-2"></i> <b>Ambil Nomor</b>
                        </a>
                        <hr>
                        <a onclick="printContent('print');" class="btn btn-warning btn-block rounded-pill fs-5 px-5 py-3 mb-2">
                            <i class="bi-printer fs-4 me-2"></i> <b>Cetak Nomor</b>
                        </a>
                    </div>
                    <a href="index.php" class="btn btn-dangger btn-lg" style="border-radius: 75%;"><i class=" bi-house-door-fill"></i></a>
                </div>                
            </div> -->
            <div id="card-action-antrian" class="hidden col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center d-grid p-5">
                        <!-- Dropdown untuk memilih petugas yang melayani -->
                        <style>
                            .hidden {
                                display: none;
                            }
                        </style>

                        <div class="mb-3 hidden" id="agen-statistik">
                            <label for="petugas" class="form-label fs-5">Agen Statistik:</label>
                            <select id="petugas" class="form-select form-select-lg rounded-pill fs-5" aria-label="Pilih Petugas">
                                <option selected disabled>Pilih Agen</option>
                                <option value="1">Acep Dangdang Purnama</option>
                                <option value="2">Ilham Sudrajat</option>
                                <option value="3">Irfan Setiawan Ibadillah</option>
                                <option value="4">Muhammad Nazwar Rusyda Arrasyid</option>
                                <option value="5">Rachma Fauziyyah</option>
                                <option value="6">Riza Se Saputra</option>
                                <option value="7">Sandi Arifin</option>
                                <!-- Tambahkan lebih banyak pilihan sesuai kebutuhan -->
                            </select>
                        </div>
                        <!-- Button pengambilan nomor antrian -->
                        <a id="insert" href="javascript:void(0)" class="hidden btn btn-info btn-block rounded-pill fs-5 px-5 py-3 mb-2">
                            <i class="bi-journal fs-4 me-2"></i> <b>Ambil Nomor</b>
                        </a>
                        <!-- <hr> -->
                        <a id="cetak-antrian" onclick="printContent('print');" class="btn btn-warning btn-block rounded-pill fs-5 px-5 py-3 mb-2">
                            <i class="bi-printer fs-4 me-2"></i> <b>Cetak Nomor</b>
                        </a>
                    </div>
                    <style>
                        .hidden {
                            display: none;
                        }
                    </style>

                    <a href="index.php" class="btn btn-danger btn-lg hidden" style="border-radius: 75%;">
                        <i class="bi-house-door-fill"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</main>
<?php
include('layouts/_footer.php');
?>