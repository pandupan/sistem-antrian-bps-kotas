<?php
include('layouts/_header.php');
?>

<!--- Content ------------------------------>
<main class="flex-shrink-0">
    <div class="container pt-5">
        <!-- Tampilkan pesan selamat datang (dihapus atau aktifkan jika perlu) -->
        <!--
    <div class="alert alert-light d-flex align-items-center mb-5" role="alert">
      <i class="bi-info-circle text-success me-3 fs-3"></i>
      <div>
        Selamat Datang di <strong>Aplikasi Antrian Berbasis Web</strong>. Silahkan pilih halaman yang ingin ditampilkan.
      </div>
    </div>
    -->

        <div class="row gx-5">
            <!-- Link Halaman Nomor Antrian -->
            <style>
                .hidden {
                    display: none;
                }
            </style>

            <div class="col-lg-6 mb-4 hidden" id="nomor-antrian">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <div class="feature-icon-1 bg-primary bg-gradient mb-4">
                            <i class="bi-people"></i>
                        </div>
                        <h3>Nomor Antrian</h3>
                        <p class="mb-4">Halaman Nomor Antrian digunakan pengunjung untuk mengambil nomor antrian.</p>
                        <a href="antrian.php" class="btn btn-primary rounded-pill px-4 py-2">
                            Tampilkan <i class="bi-chevron-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Link Halaman Panggilan Antrian -->
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-5 text-center">
                                <div class="feature-icon-1 bg-primary bg-gradient mb-4">
                                    <i class="bi-mic"></i>
                                </div>
                                <h3>Panggilan Antrian</h3>
                                <p class="mb-4">Halaman Panggilan Antrian digunakan petugas loket untuk memanggil antrian pengunjung.</p>
                                <!-- Pastikan path ke panggil.php benar -->
                                <a href="http://10.132.78.201/Aplikasi_Buku_Tamu/aplikasi-antrian-berbasis-web-master/panggil.php?loket1" class="btn btn-primary rounded-pill px-4 py-2">
                                    Loket 1 <i class="bi-chevron-right ms-2"></i>
                                </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href=http://10.132.78.201/Aplikasi_Buku_Tamu/aplikasi-antrian-berbasis-web-master/panggil.php?loket2 class="btn btn-primary rounded-pill px-4 py-2">
                                    Loket 2 <i class="bi-chevron-right ms-2"></i>
                                </a></br></br>
                                <a href="antrian.php" class="btn btn-dangger btn-lg" style="border-radius: 75%;"><i class="bi bi-stickies-fill"></i></a>
                            </div>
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