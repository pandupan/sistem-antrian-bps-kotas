<?php
// Check if table exists function
function tableExists($connection, $tableName)
{
  $result = mysqli_query($connection, "SHOW TABLES LIKE '$tableName'");
  return mysqli_num_rows($result) > 0;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <title>Buku Mitra BPS Kota Tasikmalaya</title>
  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="css/tampilan.css">
  <link rel="icon" href="./image/3278 Hebat.png" type="image">
  <!-- Bootstrap core JavaScript-->
  <script type="text/javascript" src="js/jquery.min.js"></script>
  <script type="text/javascript" src="js/popper.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
  <script type="text/javascript" src="js/bootstrap.min.js"></script>
  <script type="text/javascript" src="js/tampilan.js"></script>

  <style>
    #my_camera {
      width: 320px;
      height: 240px;
      border: 1px solid #ccc;
      border-radius: 5px;
      margin: 0 auto;
      background-color: #f8f9fa;
    }

    #my_camera video {
      width: 100% !important;
      height: 100% !important;
    }

    .modal-body {
      text-align: center;
    }

    .modal-footer button {
      margin: 0 5px;
    }

    .webcam-error {
      color: red;
      margin: 10px 0;
      display: none;
      text-align: center;
    }

    /* Style untuk tombol cetak */
    .btn-print {
      margin-left: 5px;
    }

    /* Style untuk form filter tanggal */
    .date-filter-form {
      padding: 20px;
    }

    .date-filter-form .form-group {
      margin-bottom: 15px;
    }

    .date-filter-form label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    /* Loading spinner */
    .loading-spinner {
      display: none;
      text-align: center;
      padding: 20px;
    }

    .spinner-border {
      width: 3rem;
      height: 3rem;
    }
  </style>
</head>

<body>
  <br />
  <center><i style="background-image: white;"><img src="image/3278 Hebat.png" width="260px;"></i></center><br />
  <div class="container rounded shadow p-4 mb-1 bg-white">
    <div class="row shadow-none p-3 mb-5 bg-light rounded" style="margin-top:-15px;height:auto;">
      <!-- AWAL KONTEN -->
      <div class="col-md-6 shadow-sm p-3 sm-2 bg-white rounded">
        <div class="col-md-12 shadow-sm p-3 bg-white rounded"
          style="text-align: justify; margin: 0 auto; max-width: 600px;">
          <div style="margin-bottom: 20px;">
            <p style="margin: 0 15px 15px 15px;"><strong>SAKUMIT (Sistem Aplikasi Kunjungan Mitra)</strong> yang
              dikembangkan oleh BPS Kota Tasikmalaya
              ini merupakan system aplikasi yang dipergunakan untuk mendokumentasikan Para Mitra BPS Kota Tasikmalaya
              yang
              berkunjung secara <i>luring</i> di Kantor BPS Kota Tasikmalaya.</p>
            <center>
              <img src="image/Logo_BPS_1.png" width="250px" style="margin: 10px 0; display: block;">
            </center>
          </div>

          <div style="margin-bottom: 20px;">
            <p style="margin: 15px;">Melalui SAKUMIT, diharapkan BPS Kota Tasikmalaya bisa mengontrol akuntabilitas
              Mitra BPS yang berkunjung
              secara <i>luring</i> di Kantor BPS Kota Tasikmalaya.</p>
            <center>
              <img src="image/20230110_155825.jpg" width="250px" style="margin: 10px 0; display: block;">
            </center>
          </div>
        </div>
        <div class="card shadow bg-gray-900 table-responsive p-5 mt-1 mb-1">
          <div class="text-center bg-secondary">
            <h5 class="h5 text-light mt-2">Statistik SAKUMIT</h5>
          </div>
          <?php
          include "koneksi.php";
          if (!isset($koneksi) || $koneksi->connect_error) {
            echo '<div class="alert alert-danger">Koneksi database gagal</div>';
          } else {
            if (!tableExists($koneksi, 'kunjungan_mitra')) {
              echo '<div class="alert alert-warning">Tabel kunjungan_mitra belum tersedia. Silahkan import database terlebih dahulu.</div>';
              $tgl_sekarang_count = 0;
              $kemarin_count = 0;
              $seminggu_count = 0;
              $sebulan_count = 0;
              $keseluruhan_count = 0;
            } else {
              $tgl_sekarang = date('Y-m-d');
              $sekarang = date('Y-m-d H:i:s');
              $kemarin = date('Y-m-d', strtotime('-1 day', strtotime(date('Y-m-d'))));
              $seminggu = date('Y-m-d H:i:s', strtotime('-1 week +1 day', strtotime($tgl_sekarang)));
              $bulan_ini = date('m');
              try {
                $tgl_sekarang_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM kunjungan_mitra WHERE tanggal LIKE '$tgl_sekarang%'"))[0];
                $kemarin_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM kunjungan_mitra WHERE tanggal LIKE '$kemarin%'"))[0];
                $seminggu_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM kunjungan_mitra WHERE tanggal BETWEEN '$seminggu' AND '$sekarang'"))[0];
                $sebulan_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM kunjungan_mitra WHERE month(tanggal) = '$bulan_ini'"))[0];
                $keseluruhan_count = mysqli_fetch_array(mysqli_query($koneksi, "SELECT count(*) FROM kunjungan_mitra"))[0];
              } catch (Exception $e) {
                echo '<div class="alert alert-danger">Error saat membaca data: ' . $e->getMessage() . '</div>';
                $tgl_sekarang_count = 0;
                $kemarin_count = 0;
                $seminggu_count = 0;
                $sebulan_count = 0;
                $keseluruhan_count = 0;
              }
            }
          }
          ?>
          <table class="tabel table-striped" width="100%" cellspacing="0">
            <tr>
              <td> Hari Ini</td>
              <td> : <?= $tgl_sekarang_count ?></td>
            </tr>
            <tr>
              <td> Kemarin</td>
              <td> : <?= $kemarin_count ?></td>
            </tr>
            <tr>
              <td> Minggu Ini</td>
              <td> : <?= $seminggu_count ?></td>
            </tr>
            <tr>
              <td> Bulan Ini</td>
              <td> : <?= $sebulan_count ?></td>
            </tr>
            <tr>
              <td> Keseluruhan</td>
              <td> : <?= $keseluruhan_count ?></td>
            </tr>
          </table>
        </div>
      </div></br>
      <!-- awal card-deck -->
      <div class="col-md-6">
        <div class="card">
          <div class="shadow-sm rounded-top"
            style="background-image: linear-gradient(to right top, #4287f5, #4b8cf5, #5491f5, #5c96f4, #649bf4);padding:3px;margin-top:-5px;">
            <h3 align="center" style="color:#ffff;margin:auto;padding-bottom:2px;">Input Data</h3>
          </div>
          <div class="gambar_form shadow-sm p-3 mb-5 rounded-bottom">
            <i class="close" data-toggle="tooltip" title="Hapus gambar" id="hapus_gambar"
              style="color:grey;font-size:18px">×</i>
            <span id="gambar_form"><img id="avatar" src="image/image_placeholder_2.png" style="width:50%" alt="..."
                class="rounded" data-toggle="tooltip" title="Klik Buka Kamera untuk berfoto !"></span>
            <canvas id="c" width="320" height="240" style="display:none;"></canvas>
            <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#myModal"
              id="buka_kamera"><i class="fa fa-camera"></i> Buka Kamera</button>
            <div class="alert alert-danger" id="tooltip1"
              style="font-size:10px;padding: 2px;margin:0 auto;width:200px;text-align:center;">
              Klik<strong> Buka Kamera</strong> untuk berfoto
            </div>
          </div>
        </div>

        <!-- Form with AJAX submission -->
        <form class="form-user" name="myForm" id="form-user-id" autocomplete="off">
          <div class="form-group">
            <h5>Silahkan isi data Anda :</h5></label>
            <br>

            <div class="form-group">
              <label for="nik">NIK</label>
              <div class="form-inline">
                <input type="text" class="form-control" name="nik" id="nik" placeholder="NIK sesuai 'SOBAT BPS'"
                  autofocus autocomplete="off" required>
                <button type="button" class="btn btn-primary btn-sm ml-3" id="btn_cari_nik">Cari</button>
              </div>
              <div class="alert alert-danger" id="tooltip2"
                style="font-size:10px;padding: 2px;margin:0 auto;width:200px;text-align:center;">
                Mohon isi NIK anda
              </div>
            </div>
            <div id="load_data_cocok">
              <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" class="form-control form-control-sm" name="nama" id="nama"
                  placeholder="Apakah Nama Sesuai dengan NIK ?" disabled>
              </div>
              <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" class="form-control form-control-sm" name="alamat" id="alamat" placeholder="Alamat"
                  required autocomplete="off" disabled>
              </div>
              <div class="form-group">
                <label for="nohp">No Handphone</label>
                <input type="text" class="form-control form-control-sm" name="nohp" id="nohp" placeholder="No WA"
                  required autocomplete="off" disabled>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control form-control-sm" name="email" id="email" placeholder="Email"
                  required autocomplete="off" disabled>
              </div>
            </div>
            <div class="form-group">
              <label for="keperluan">Keperluan </label>
              <select class="custom-select" name="keperluan" id="keperluan" required>
                <option disabled selected value="">--pilih--</option>
                <option value="Input/Entri Data">Input/Entri Data</option>
                <option value="Perbaikan Data">Perbaikan Data</option>
                <option value="Berjumpa Karyawan">Berjumpa Karyawan</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <div class="form-inline" style="display:none;" id="div_keperluan_lain">
                <input type="text" class="form-control form-control-sm" name="keperluan_lain" id="keperluan_lain"
                  placeholder="isi keperluan anda" autocomplete="off">
                <button type="button" class="btn btn-primary btn-sm ml-3" id="btn_back_keperluan_lain">Back</button>
              </div>
              <div class="alert alert-danger" id="tooltip3"
                style="font-size:10px;padding: 2px;margin:0 auto;width:200px;text-align:center;">
                Mohon isi keperluan anda
              </div>
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-2 col-sm-12 d-flex">
              <button type="submit" class="btn btn-primary btn-sm mr-2" id="button_simpan"
                style="margin-left:-15px;margin-top:-2px;"><i class="fa fa-archive"></i> Simpan</button>
              <a href="http://10.132.78.201:80/Aplikasi_Buku_Tamu/tombol/" class="ml-auto"
                style="color: #f8f8f8; font-size: 20px; text-decoration: none; margin-top: -2px; transition: all 0.2s ease; display: inline-block; padding: 3px;"
                title="Home" onmouseover="this.style.color='#000'; this.style.textShadow='0 2px 4px rgba(0,0,0,0.3)'"
                onmouseout="this.style.color='#f8f8f8'; this.style.textShadow='none'"
                onmousedown="this.style.transform='translateY(2px)'; this.style.textShadow='0 1px 2px rgba(0,0,0,0.5)'"
                onmouseup="this.style.transform='translateY(0px)'; this.style.textShadow='0 2px 4px rgba(0,0,0,0.3)'">
                <i class="fa fa-home"></i>
              </a>
              <div class="alert alert-success" id="valid-feedback"
                style="font-size:11px;padding:8px;display:inline;margin-top:20px; margin-left:10px;">
                <strong>Berhasil</strong> menyimpan data <i class="fa fa-check"></i>
              </div>
            </div>
          </div>
          <!-- Hidden input for photo -->
          <input type="hidden" id="foto_canvas" name="foto" value="tidak ada">
        </form>
      </div>

      <!-- KONTEN TABEL BAWAH -->
      <div class="col-lg-12 shadow-sm p-3 mb-2 bg-white rounded">
        <div class="card">
          <div class="row shadow-sm mb-2 bg-white rounded-top"
            style="background-image: linear-gradient(to right top, #4287f5, #4b8cf5, #5491f5, #5c96f4, #649bf4);padding:5px;margin-top:-20px;">
            <div class="col-sm-6" style="text-align:center;">
              <h4 style="color:#ffff;margin:auto;margin-top:2px;">Data Tamu</h4>
            </div>
            <div class="col-sm-3">
              <input class="form-control form-control-sm" id="myInput" type="text" placeholder="Search..">
            </div>
            <div class="col-sm-3" style="text-align:right;">
              <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#printModal"
                title="Cetak Data">
                <i class="fa fa-print"></i> cetak
              </button>
            </div>
          </div>
          <div id="tampildata" class="">
            <?php
            if (isset($koneksi) && !$koneksi->connect_error && tableExists($koneksi, 'kunjungan_mitra')) {
              include 'tampil.php';
            } else {
              echo '<div class="alert alert-info">Data tamu akan tampil setelah tabel database dibuat.</div>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal form kamera -->
    <div class="modal fade" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">
          <form class="temp_foto" action="">
            <!-- Modal Header -->
            <div class="modal-header">
              <h4 class="modal-title">Swafoto</h4>
              <button type="button" class="close" data-dismiss="modal" id="tutup_kamera">×</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body" align="center">
              <div id="my_camera" class="rounded"></div>
              <div class="webcam-error" id="webcam-error">
                Terjadi masalah saat memuat kamera. Mohon coba lagi atau berikan izin kamera.
              </div>
              <br />
              <button type="button" class="btn btn-secondary btn-sm" id="ambil_foto">Capture</button>
              <button type="button" data-dismiss="modal" class="btn btn-success btn-sm" id="simpan_gambar">Simpan
                gambar</button>
              <button type="button" class="btn btn-secondary btn-sm" id="batal_simpan">Batal</button>
              <button type="button" class="btn btn-info btn-sm" id="coba_lagi_webcam" style="display:none;">Coba
                Lagi</button>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal untuk Filter Tanggal Cetak -->
    <div class="modal fade" id="printModal" tabindex="-1" role="dialog" aria-labelledby="printModalLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="printModalLabel">
              <i class="fa fa-print"></i> Cetak Data Tamu
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="printForm" class="date-filter-form">
              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                Silahkan pilih rentang tanggal dan format export data.
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="tanggal_dari">
                      <i class="fa fa-calendar"></i> Tanggal Dari:
                    </label>
                    <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="tanggal_sampai">
                      <i class="fa fa-calendar"></i> Tanggal Sampai:
                    </label>
                    <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai" required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="filter_keperluan">
                      <i class="fa fa-filter"></i> Filter Keperluan (Opsional):
                    </label>
                    <select class="form-control" id="filter_keperluan" name="filter_keperluan">
                      <option value="">-- Semua Keperluan --</option>
                      <option value="Input/Entri Data">Input/Entri Data</option>
                      <option value="Perbaikan Data">Perbaikan Data</option>
                      <option value="Berjumpa Karyawan">Berjumpa Karyawan</option>
                      <option value="Lainnya">Lainnya</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="export_format">
                      <i class="fa fa-file"></i> Format Export:
                    </label>
                    <select class="form-control" id="export_format" name="export_format" required>
                      <option value="">-- Pilih Format --</option>
                      <option value="excel">
                        <i class="fa fa-file-excel-o"></i> Excel (.csv)
                      </option>
                      <option value="word">
                        <i class="fa fa-file-word-o"></i> Word (.doc)
                      </option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="alert alert-warning" style="display: none;" id="dateWarning">
                <i class="fa fa-exclamation-triangle"></i>
                Tanggal sampai tidak boleh lebih kecil dari tanggal mulai!
              </div>
            </form>

            <!-- Loading indicator -->
            <div class="loading-spinner" id="loadingSpinner" style="display: none;">
              <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
              </div>
              <p class="mt-2">Sedang memproses data...</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              <i class="fa fa-times"></i> Batal
            </button>
            <button type="button" class="btn btn-info" id="btnPreview">
              <i class="fa fa-eye"></i> Preview Data
            </button>
            <button type="button" class="btn btn-success" id="btnCetak">
              <i class="fa fa-print"></i> Cetak Sekarang
            </button>
          </div>
        </div>
      </div>
    </div>

    <script>
      $(document).ready(function () {
        // Handler untuk tombol "Coba Lagi"
        $("#coba_lagi_webcam").click(function () {
          $("#webcam-error").hide();
          $(this).hide();
          // Panggil fungsi initializeWebcam() yang sudah didefinisikan di tampilan.js
          setTimeout(function () {
            try {
              Webcam.reset();
              initializeWebcam();
            } catch (e) {
              console.error("Error saat mencoba ulang webcam:", e);
              $("#webcam-error").show();
              $("#coba_lagi_webcam").show();
            }
          }, 1000);
        });

        // Tangkap error Webcam dan tambahkan tombol coba lagi
        if (typeof Webcam !== 'undefined') {
          Webcam.on('error', function (err) {
            $("#webcam-error").show();
            $("#coba_lagi_webcam").show();
          });
        }

        // === SCRIPT UNTUK FITUR CETAK ===
        // Set tanggal default (bulan ini)
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        $("#tanggal_dari").val(firstDay.toISOString().split('T')[0]);
        $("#tanggal_sampai").val(lastDay.toISOString().split('T')[0]);

        // Handler ketika modal print dibuka
        $('#printModal').on('show.bs.modal', function (event) {
          // Reset form
          $("#dateWarning").hide();
          $("#loadingSpinner").hide();
          $(".date-filter-form").show();
          $("#export_format").val(''); // Reset pilihan format
        });

        // Validasi tanggal
        $("#tanggal_dari, #tanggal_sampai").change(function () {
          validateDates();
        });

        // Fungsi validasi tanggal
        function validateDates() {
          const dari = $("#tanggal_dari").val();
          const sampai = $("#tanggal_sampai").val();

          if (dari && sampai) {
            const dateFrom = new Date(dari);
            const dateTo = new Date(sampai);

            if (dateFrom > dateTo) {
              $("#dateWarning").show();
              $("#btnPreview, #btnCetak").prop('disabled', true);
              return false;
            } else {
              $("#dateWarning").hide();
              $("#btnPreview, #btnCetak").prop('disabled', false);
              return true;
            }
          }
          return true;
        }

        // Handler preview data
        $("#btnPreview").click(function () {
          if (!validateForm()) return;

          const formData = {
            action: 'preview',
            tanggal_dari: $("#tanggal_dari").val(),
            tanggal_sampai: $("#tanggal_sampai").val(),
            filter_keperluan: $("#filter_keperluan").val()
          };

          // Show loading
          showLoading(true);

          // AJAX call untuk preview
          $.ajax({
            url: 'export_handler.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
              showLoading(false);

              if (response.error) {
                alert('Error: ' + response.error);
              } else {
                const message = 'Data ditemukan: ' + response.count + ' record\n' +
                  'Rentang tanggal: ' + formatTanggal(formData.tanggal_dari) + ' s/d ' + formatTanggal(formData.tanggal_sampai);
                alert(message);
              }
            },
            error: function (xhr, status, error) {
              showLoading(false);
              console.error('Preview error:', xhr.responseText);
              alert('Terjadi kesalahan saat preview data: ' + error);
            }
          });
        });

        // Handler cetak
        $("#btnCetak").click(function () {
          if (!validateForm()) return;

          const exportFormat = $("#export_format").val();
          if (!exportFormat) {
            alert('Mohon pilih format export terlebih dahulu');
            return;
          }

          const formData = {
            action: 'export',
            type: exportFormat,
            tanggal_dari: $("#tanggal_dari").val(),
            tanggal_sampai: $("#tanggal_sampai").val(),
            filter_keperluan: $("#filter_keperluan").val()
          };

          // Show loading
          showLoading(true);

          // Create form untuk download
          const form = $('<form>', {
            'method': 'POST',
            'action': 'export_handler.php',
            'target': exportFormat === 'pdf' ? '_blank' : '_self'
          });

          // Add form data
          $.each(formData, function (key, value) {
            form.append($('<input>', {
              'type': 'hidden',
              'name': key,
              'value': value
            }));
          });

          // Submit form
          $('body').append(form);
          form.submit();
          form.remove();

          // Hide loading after a delay
          setTimeout(function () {
            showLoading(false);
            if (exportFormat !== 'pdf') {
              $("#printModal").modal('hide');
            }
          }, 2000);
        });

        // Fungsi untuk show/hide loading
        function showLoading(show) {
          if (show) {
            $("#loadingSpinner").show();
            $(".date-filter-form").hide();
          } else {
            $("#loadingSpinner").hide();
            $(".date-filter-form").show();
          }
        }

        // Fungsi validasi form lengkap
        function validateForm() {
          const dari = $("#tanggal_dari").val();
          const sampai = $("#tanggal_sampai").val();
          const format = $("#export_format").val();

          if (!dari || !sampai) {
            alert('Mohon isi tanggal dari dan tanggal sampai');
            return false;
          }

          if (!validateDates()) {
            return false;
          }

          return true;
        }

        // Fungsi format tanggal untuk tampilan
        function formatTanggal(dateString) {
          const date = new Date(dateString);
          const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            timeZone: 'Asia/Jakarta'
          };
          return date.toLocaleDateString('id-ID', options);
        }
      });
    </script>


    <footer class="text-center">
      <div class="text-center p-0">
        <a href="https://tasikmalayakota.bps.go.id">@ BPS Kota Tasikmalaya</a>
      </div>
    </footer>
  </div>
</body>

</html>