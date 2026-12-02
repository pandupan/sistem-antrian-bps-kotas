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

                            <center>
                                <img class="responsive" src="assets/img/PoStat3.png" alt="" style="width: auto; height: auto;">
                            </center>
                            <p class="text-center"> PST - Kota Tasikmalaya</p>
                            <hr>
                            <h4 class="pt-4 text-center">NOMOR ANTRIAN</h4>
                            <!-- menampilkan informasi jumlah antrian -->
                            <h1 id="antrian" class="display-1 fw-bold text-black text-center lh-1 pb-2"></h1>
                            <!-- Tempat untuk menampilkan nama petugas yang melayani -->
                            <p id="nama-petugas" class="text-center fw-bold"></p>
                            <hr>
                            <p class="text-center">Silahkan tunggu sampai nomor anda dipanggil waktu antrian</p>
                            <p class="text-center">BUDAYAKAN ANTRI DAN TERTIB</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
<?php
include('layouts/_footer.php');
?>