<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu BPS Kota Tasikmalaya</title>
    <script type="text/javascript" src="./js/jquery-3.6.3.min.js"></script>
    <script type="text/javascript" src="./js/webcam.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <script src="https://kit.fontawesome.com/aca8644bb6.js" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/img/3278 Hebat.png" type="image/x-icon">
    <link href="./dist/output.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

    <!-- Font Awesome Kit -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- Fallback jika Font Awesome Kit gagal -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="font-lato ">
    <!-- Dialog Box Kamera -->
    <div class="hidden" id="dialogbox_kamera">
        <div class="fixed z-10 grid content-center w-screen h-screen bg-black bg-opacity-30 px-5">
            <div class="flex justify-center">
                <div class="relative overflow-hidden w-full sm:w-4/6 lg:w-3/6 xl:w-5/12 2xl:w-2/6 bg-white rounded-lg bg-opacity-100 px-2 sm:px-4 pt-10">
                    <button class="absolute top-0 right-0 px-4 sm:px-6 py-2" onclick="tutupKamera()">
                        <i class="fa-solid fa-xmark text-gray-200 hover:text-red-600 text-lg"></i>
                    </button>
                    <div class="border-2 rounded-lg w-full h-80 md:h-96" id="kamera_popup"></div>
                    <canvas id="canvas" class="hidden object-cover w-full h-80"></canvas>
                    <div class="flex justify-center flex-row">
                        <button type="button" id="btn_ambil_gambar" onclick="ambilGambar()" class="bg-amber-400 text-white text-3xl font-semibold px-5 py-1 my-3 rounded-md hover:bg-amber-500">
                            <i class="fa-solid fa-camera"></i>
                        </button>
                        <button type="button" id="btn_simpan_gambar" onclick="simpanGambar()" class="hidden bg-green-500 text-white text-3xl w-14 font-semibold py-1 my-3 mx-1.5 rounded-md hover:bg-green-600">
                            <div class="flex justify-center">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        </button>
                        <button type="button" id="btn_batal_gambar" onclick="batalGambar()" class="hidden bg-red-600 text-white text-3xl w-14 font-semibold px-5 py-1 my-3 mx-1.5 rounded-md hover:bg-red-700">
                            <div class="flex justify-center">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- Dialog box code remains the same -->
    </div>

    <!-- Dialog Box Hapus Data -->
    <div class="hidden fixed inset-0 bg-black bg-opacity-30 z-50 flex items-center justify-center px-5" id="dialogbox_hapus">
        <!-- Dialog box code remains the same -->
    </div>

    <!-- Container Isi -->
    <div class="bg-white">
        <!-- Bagian Atas -->
        <div class="bg-local bg-no-repeat bg-auto pt-10 pb-16 px-5 sm:px-14" style="background-image: url('./svg/BG Upper 1 Biggest.svg')">
            <div class="max-w-7xl mx-auto grid grid-cols-1 xl:grid-cols-5 gap-12">
                <!-- Bagian info dan Statistik Pengunjung -->
                <div class="xl:col-span-2">
                    <!-- Info SABUTA -->
                    <div class="text-white mb-8">
                        <div class="flex items-center">
                            <div class="w-auto bg-white px-14 py-2 -ml-5 sm:-ml-14 rounded-r-md">
                                <img src="./svg/BPS Kota Tasikmalaya  1.png" alt="Logo BPS Kota Tasikmalaya">
                            </div>
                        </div>
                        <h3 class="font-montserrat font-extrabold text-2xl sm:text-4xl mt-6 mb-4">Sistem Aplikasi Buku Tamu</h3>
                        <p class="text-justify text-sm">SABUTA (Sistem Aplikasi Buku Tamu) adalah aplikasi yang dikembangkan oleh BPS Kota Tasikmalaya untuk mendokumentasikan pengunjung secara luring. Aplikasi ini memastikan akuntabilitas dan pengelolaan data tamu yang berkunjung ke kantor BPS Kota Tasikmalaya.</p>
                    </div>
                    
                    <!-- Statistik Pengunjung -->
                    <div class="bg-white rounded-xl shadow-xl p-1">
                        <h4 class="font-bold text-xl mb-1 text-center text-gray-800"><i class="fa-solid fa-chart-simple mr-2" aria-hidden="true"></i> Statistik Pengunjung</h4>
                        <?php
                        include "koneksi.php";
                        if (!isset($koneksi) || $koneksi->connect_error) {
                            echo '<div class="bg-red-100 text-red-600 p-1 rounded-lg text-sm mb-2">Koneksi database gagal. Silakan coba lagi nanti.</div>';
                        } else {
                            $table_check = mysqli_query($koneksi, "SHOW TABLES LIKE 'tamu'");
                            if (mysqli_num_rows($table_check) == 0) {
                                echo '<div class="bg-yellow-100 text-yellow-600 p-3 rounded-lg text-sm mb-2">Tabel tamu tidak ditemukan.</div>';
                                $tgl_sekarang_count = $kemarin_count = $seminggu_count = $sebulan_count = $keseluruhan_count = 0;
                            } else {
                                $tgl_sekarang = date('Y-m-d');
                                $sekarang = date('Y-m-d H:i:s');
                                $kemarin = date('Y-m-d', strtotime('-1 day'));
                                $seminggu = date('Y-m-d H:i:s', strtotime('-1 week +1 day'));
                                $bulan_ini = date('m');
                                $tgl_sekarang_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM tamu WHERE tanggal LIKE '$tgl_sekarang%'"))[0];
                                $kemarin_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM tamu WHERE tanggal LIKE '$kemarin%'"))[0];
                                $seminggu_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM tamu WHERE tanggal BETWEEN '$seminggu' AND '$sekarang'"))[0];
                                $sebulan_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM tamu WHERE month(tanggal) = '$bulan_ini'"))[0];
                                $keseluruhan_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM tamu"))[0];
                            }
                        }
                        ?>
                        <table class="w-full text-gray-700">
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-1 px-2 flex items-center"><i class="fas fa-calendar-day mr-2 text-blue-500" aria-hidden="true"></i> Hari Ini</td>
                                <td class="py-1 px-2 text-right font-medium"><?= $tgl_sekarang_count ?></td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-1 px-2 flex items-center"><i class="fas fa-calendar-alt mr-2 text-blue-500" aria-hidden="true"></i> Kemarin</td>
                                <td class="py-1 px-2 text-right font-medium"><?= $kemarin_count ?></td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-1 px-2 flex items-center"><i class="fas fa-calendar-week mr-2 text-blue-500" aria-hidden="true"></i> Minggu Ini</td>
                                <td class="py-1 px-2 text-right font-medium"><?= $seminggu_count ?></td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-1 px-2 flex items-center"><i class="fa-solid fa-calendar-plus mr-2 text-blue-500" aria-hidden="true"></i> Bulan Ini</td>
                                <td class="py-1 px-2 text-right font-medium"><?= $sebulan_count ?></td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="py-1 px-2 flex items-center font-semibold"><i class="fas fa-users mr-2 text-blue-500" aria-hidden="true"></i> Total</td>
                                <td class="py-1 px-2 text-right font-semibold"><?= $keseluruhan_count ?></td>
                            </tr>
                        </table>
                        <div class="mt-4 flex justify-between items-center">
                            <!-- Tombol Refresh di sebelah kiri -->
                            <button onclick="location.reload()" class="bg-white-500 text-white px-2 py-1 rounded-md hover:bg-blue-500 flex items-center">
                                <i class="fas fa-sync-alt mr-1.45" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Formulir Kunjungan -->
                <div class="xl:col-span-3 bg-white rounded-xl shadow-xl p-6">
                    <h2 class="font-montserrat font-black text-2xl sm:text-3xl text-center mb-6 text-gray-800"></i> Formulir Kunjungan</h2>
                    <form id="form_tamu" name="form_tamu" method="post" action="simpan.php">
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                            <div class="xl:row-span-3">
                                <div id="div_gbr_form" class="border-2 border-gray-200 rounded-lg h-48 flex justify-center items-center">
                                    <i id="icon_gbr_form" class="fa-solid fa-image text-5xl text-gray-200" aria-hidden="true"></i>
                                </div>
                                <div class="flex justify-center mt-8">
                                    <button type="button" onclick="bukaKamera()" class="bg-amber-400 text-white px-4 py-2 rounded-md hover:bg-amber-500 flex items-center">
                                        <i class="fa-solid fa-camera mr-2" aria-hidden="true"></i> Ambil Gambar
                                    </button>
                                </div>
                                <input type="hidden" id="foto" name="foto">
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="nama" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-user mr-2 text-blue-500" aria-hidden="true"></i> Nama Pengunjung</label>
                                <input type="text" id="nama" name="nama" placeholder="Nama Pengunjung" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="no_hp" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-phone mr-2 text-blue-500" aria-hidden="true"></i> Nomor Handphone/Whatsapp</label>
                                <input type="tel" id="no_hp" name="no_hp" placeholder="08**********" pattern="[0-9]{10,13}" maxlength="13" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="border-2 border-gray-200 rounded-md w-full py-1 px-3" required>
                                <p id="no_hp_error" class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="email" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-envelope mr-2 text-blue-500" aria-hidden="true"></i> Email</label>
                                <input type="email" id="email" name="email" placeholder="email@example.com" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="alamat" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-location-dot mr-2 text-blue-500" aria-hidden="true"></i> Alamat Pengunjung</label>
                                <input type="text" id="alamat" name="alamat" placeholder="Alamat Pengunjung" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="pekerjaan" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-briefcase mr-2 text-blue-500" aria-hidden="true"></i> Pekerjaan</label>
                                <select name="pekerjaan" id="pekerjaan" onchange="pekerjaanLain(event)" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                    <option disabled selected value="">Pilih Pekerjaan</option>
                                    <option value="Pelajar/Mahasiswa">Pelajar/Mahasiswa</option>
                                    <option value="Peneliti/Dosen">Peneliti/Dosen</option>
                                    <option value="ASN/PNS/TNI/POLRI">ASN/PNS/TNI/POLRI</option>
                                    <option value="Pegawai BUMN/D">Pegawai BUMN/D</option>
                                    <option value="Umum/Swasta">Umum/Swasta</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="hidden mt-2" id="div_pekerjaan_lain">
                                    <div class="border-2 border-gray-200 flex rounded-md">
                                        <input type="text" name="pekerjaan_lain" id="pekerjaan_lain" placeholder="Tulis pekerjaan Anda" class="w-full py-1 px-3">
                                        <button type="button" onclick="backPekerjaanLain()" class="px-3 text-gray-500 hover:text-gray-800">
                                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="instansi" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-building mr-2 text-blue-500" aria-hidden="true"></i> Instansi</label>
                                <select name="instansi" id="instansi" onchange="instansiLain(event)" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                    <option disabled selected value="">Pilih Instansi</option>
                                    <option value="Lembaga Penelitian dan Pendidikan">Lembaga Penelitian dan Pendidikan</option>
                                    <option value="Pemerintah Kota Tasikmalaya">Pemerintah Kota Tasikmalaya</option>
                                    <option value="Pemerintah Kabupaten Kota">Pemerintah Kabupaten/Kota</option>
                                    <option value="Pemerintah Provinsi/Pusat">Pemerintah Provinsi/Pusat</option>
                                    <option value="Instansi Vertikal">Instansi Vertikal</option>
                                    <option value="BUMN/BUMD">BUMN/BUMD</option>
                                    <option value="Swasta">Swasta</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="hidden mt-2" id="div_instansi_lain">
                                    <div class="border-2 border-gray-200 flex rounded-md">
                                        <input type="text" name="instansi_lain" id="instansi_lain" placeholder="Tulis instansi Anda" class="w-full py-1 px-3">
                                        <button type="button" onclick="backInstansiLain()" class="px-3 text-gray-500 hover:text-gray-800">
                                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div>
                                <label for="keperluan" class="block font-semibold mb-1 flex items-center"><i class="fa-solid fa-clipboard-list mr-2 text-blue-500" aria-hidden="true"></i> Keperluan</label>
                                <select name="keperluan" id="keperluan" onchange="keperluanLain(event)" class="border-2 border-gray-200 rounded-md w-full py-1 px-3">
                                    <option disabled selected value="">Pilih Keperluan</option>
                                    <option value="Akses Produk Statistik (PST Online)">Akses Produk Statistik (PST)</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div class="hidden mt-2" id="div_keperluan_lain">
                                    <div class="border-2 border-gray-200 flex rounded-md">
                                        <input type="text" name="keperluan_lain" id="keperluan_lain" placeholder="Tulis keperluan Anda" class="w-full py-1 px-3">
                                        <button type="button" onclick="backKeperluanLain()" class="px-3 text-gray-500 hover:text-gray-800">
                                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="error hidden italic text-red-600 text-sm mt-1"></p>
                            </div>
                            <div class="flex justify-start mt-2">
                                <button type="submit" id="btn_submit" class="bg-green-500 text-white px-6 py-2 rounded-md hover:bg-green-600 flex items-center">
                                    <i class="fa-solid fa-save mr-2" aria-hidden="true"></i> Simpan
                                </button>
                                <a href="http://10.132.78.201:80/Aplikasi_Buku_Tamu/tombol/" class="ml-auto"
                                    style="color: #fcfcfc; font-size: 20px; text-decoration: none; margin-top: -2px; transition: all 0.2s ease; display: inline-block; padding: 3px;"
                                    title="Home" onmouseover="this.style.color='#313131'; this.style.textShadow='0 2px 4px rgba(0,0,0,0.3)'"
                                    onmouseout="this.style.color='#fcfcfc'; this.style.textShadow='none'"
                                    onmousedown="this.style.transform='translateY(2px)'; this.style.textShadow='0 1px 2px rgba(0,0,0,0.5)'"
                                    onmouseup="this.style.transform='translateY(0px)'; this.style.textShadow='0 2px 4px rgba(0,0,0,0.3)'">
                                    <i class="fa fa-home"></i>
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Pengunjung -->
<div class="max-w-7xl mx-auto px-5 sm:px-20 py-10">
    <div class="bg-white rounded-xl shadow-xl p-6">
        <div class="flex justify-between items-center mb-3">
            <h2 class="font-montserrat font-semibold text-base text-gray-800">
                <i class="fa-solid fa-database mr-2" aria-hidden="true"></i> Data Pengunjung
            </h2>
            <div class="mt-4 flex justify-start gap-3">
                <form method="get" class="flex flex-nowrap gap-2 items-center">
                    <input name="dariTanggal" type="date" class="border border-gray-200 rounded-md py-1 px-2 text-sm w-36 sm:w-36" value="<?= isset($_GET['dariTanggal']) ? $_GET['dariTanggal'] : '' ?>">
                    <input name="sampaiTanggal" type="date" class="border border-gray-200 rounded-md py-1 px-2 text-sm w-36 sm:w-36" value="<?= isset($_GET['sampaiTanggal']) ? $_GET['sampaiTanggal'] : '' ?>">
                    <button type="submit" class="bg-green-500 text-white px-3 py-1.5 text-sm rounded-md hover:bg-green-600 flex items-center">
                        <i class="fa-solid fa-search mr-1.5" aria-hidden="true"></i> Cari
                    </button>
                </form>
                
                <!-- Tombol Cetak - Hanya muncul setelah pencarian -->
                <?php if (isset($_GET['dariTanggal']) && isset($_GET['sampaiTanggal']) && !empty($_GET['dariTanggal']) && !empty($_GET['sampaiTanggal'])): ?>
                <div class="flex gap-2">
                    <button id="cetak-data" onclick="printContent('print');" class="bg-blue-500 text-white font-semibold px-3 py-1.5 text-sm rounded-md hover:bg-blue-600 flex items-center">
                        <i class="fa-solid fa-print mr-2" aria-hidden="true"></i> Cetak Data
                    </button>
                    
                    <!-- Notifikasi untuk range tanggal yang dipilih -->
                    <div class="bg-green-100 text-green-700 px-3 py-1.5 text-sm rounded-md flex items-center">
                        <i class="fa-solid fa-info-circle mr-2" aria-hidden="true"></i>
                        Data dari <?= date('d/m/Y', strtotime($_GET['dariTanggal'])) ?> sampai <?= date('d/m/Y', strtotime($_GET['sampaiTanggal'])) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Notifikasi jika belum melakukan pencarian -->
        <?php if (!isset($_GET['dariTanggal']) || !isset($_GET['sampaiTanggal']) || empty($_GET['dariTanggal']) || empty($_GET['sampaiTanggal'])): ?>
        <?php endif; ?>
        
        <div id="tampildata">
            <?php
            if (isset($koneksi) && !$koneksi->connect_error) {
                include 'tampil.php';
            } else {
                echo '<div class="bg-blue-100 text-blue-600 p-3 rounded-lg text-sm">Koneksi database gagal atau tabel belum dibuat.</div>';
            }
            ?>
        </div>
    </div>
</div>

        <!-- Footer -->
        <div class="bg-local bg-no-repeat bg-bottom bg-auto text-white text-center py-6" style="background-image: url('./svg/BG Bottom 1 Biggest.svg')">
    <span class="font-semibold text-sm">
        <a href="" class="text-white no-underline hover:text-white mr-2" aria-label="Ke Halaman Utama">
            <i class="fa-solid fa-copyright" aria-hidden="true"></i>
        </a>
        <a href="https://tasikmalayakota.bps.go.id/id" class="text-white no-underline hover:text-white" aria-label="Ke Halaman BPS">
            2026 Badan Pusat Statistik Kota Tasikmalaya
        </a>
    </span>
</div>

    <!-- JavaScript -->
    <script>
        function pekerjaanLain(event) {
            if (event.target.value === "lainnya") {
                $("#div_pekerjaan_lain").removeClass("hidden");
                $("#pekerjaan").addClass("hidden");
            }
        }

        function backPekerjaanLain() {
            $("#div_pekerjaan_lain").addClass("hidden");
            $("#pekerjaan").removeClass("hidden").val("");
        }

        function instansiLain(event) {
            if (event.target.value === "lainnya") {
                $("#div_instansi_lain").removeClass("hidden");
                $("#instansi").addClass("hidden");
            }
        }

        function backInstansiLain() {
            $("#div_instansi_lain").addClass("hidden");
            $("#instansi").removeClass("hidden").val("");
        }

        function keperluanLain(event) {
            if (event.target.value === "lainnya") {
                $("#div_keperluan_lain").removeClass("hidden");
                $("#keperluan").addClass("hidden");
            }
        }

        function backKeperluanLain() {
            $("#div_keperluan_lain").addClass("hidden");
            $("#keperluan").removeClass("hidden").val("");
        }

        // Fungsi untuk cetak data
        function printContent(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // Reload halaman setelah print
        }
    </script>
</body>
</html>