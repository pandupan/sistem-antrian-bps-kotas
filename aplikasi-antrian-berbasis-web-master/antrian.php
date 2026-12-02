<?php
include('layouts/_header.php');
include('config/config.php');
$loket = isset($_GET['loket']) ? $_GET['loket'] : NULL;
?>

<!-- Style Khusus Printer Thermal 58mm -->
<style>
@media print {
    /* Sembunyikan seluruh elemen di luar area #print */
    body * {
        visibility: hidden;
    }

    /* Tampilkan hanya kontainer nomor antrian */
    #print, #print * {
        visibility: visible;
    }

    /* Atur layout khusus kertas 58mm */
    #print {
        position: absolute;
        left: 0;
        top: 0;
        width: 48mm; /* Lebar cetak efektif printer 58mm */
        margin: 0;
        padding: 0 2mm !important;
        border: none !important; /* Hapus border saat dicetak */
        font-family: 'Courier New', Courier, monospace; /* Font jelas untuk printer thermal */
        color: #000 !important;
    }

    /* Penyesuaian gambar/logo agar tidak meluber */
    #print img {
        width: 120px !important;
        height: auto !important;
    }

    /* Penyesuaian teks & spacing */
    #print p {
        font-size: 9pt !important;
        margin-bottom: 2px !important;
    }

    #print h4 {
        font-size: 11pt !important;
        margin: 4px 0 !important;
    }

    #print h1#antrian {
        font-size: 32pt !important; /* Ukuran nomor antrian tetap menonjol */
        margin: 4px 0 !important;
    }

    #print hr {
        border-top: 1px dashed #000 !important;
        margin: 4px 0 !important;
        opacity: 1 !important;
    }
}
</style>

<!--- Content ------------------------------->
<main class="flex-shrink-0">
    <div class="container pt-5">
        <div class="row justify-content-lg-center">
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-lg">
                    <div class="card-body text-center d-grid p-4">
                        
                        <!-- Area Struk yang Akan Dicetak -->
                        <div id="print" class="border border-dark rounded-2 py-3 px-2 mb-2">
                            <p class="text-center fw-bold mb-1">SELAMAT DATANG</p>
                            <center>
                                <img class="responsive" src="assets/img/PoStat5.png" alt="Logo" style="width: 180px; height: auto;">
                            </center>
                            <hr>
                            <h4 class="pt-2 text-center fw-bold">NOMOR ANTRIAN</h4>
                            
                            <!-- Nomor Antrian -->
                            <h1 id="antrian" class="display-1 fw-bold text-black text-center lh-1 my-2">-</h1>
                            
                            <!-- Nama Petugas -->
                            <p id="nama-petugas" class="text-center fw-bold"></p>
                            <hr>
                            <p class="text-center small mb-1">Silakan tunggu sampai nomor Anda dipanggil.</p>
                            <p class="text-center fw-bold small mb-0">BUDAYAKAN ANTRI DAN TERTIB!</p>
                        </div>

                    </div>
                </div>
            </div>

            <!--<div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center d-grid p-5">  -->
                        <!-- Tombol Cetak -->
                        <!--<a onclick="printContent('print');" class="btn btn-warning btn-block rounded-pill fs-5 px-5 py-3 mb-2 text-white">
                            <i class="bi-printer fs-4 me-2"></i> <b>Cetak Nomor</b>
                        </a>
                    </div>
                    <a href="index.php" class="btn btn-danger btn-lg text-center mx-auto mb-4" style="border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi-house-door-fill"></i>
                    </a>
                </div>                
            </div> -->
        </div>
    </div>
</main>

<!-- Fungsi JavaScript Cetak -->
<script type="text/javascript">
function printContent(el) {
    window.print();
}
</script>

<?php
include('layouts/_footer.php');
?>