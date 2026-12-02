<!-- Footer -->
<footer class="footer mt-auto py-4">
    <div class="container-fluid">
        <!-- copyright -->
        <div class="copyright text-center mb-2 mb-md-0">
            - <a class="text-primary text-decoration-none" href="https://tasikmalayakota.bps.go.id/">Badan Pusat Stastistik Kota Tasikmlaya</a> - <br>&copy; 2024</br>Rights Reserved.</br>
        </div>
    </div>
</footer>
<!-- load file audio bell antrian -->
<audio id="tingtung" src="assets/audio/tingtung.mp3"></audio>

<!-- jQuery Core -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<!-- Popper and Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>

<!-- DataTables -->
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.10.25/datatables.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        // tampilkan jumlah antrian
        $('#antrian').load('get_antrian.php', function(response) {
            if (response > 0) {
                $('#card-action-antrian').removeClass("hidden");
                console.log("ada");
            }
        });

        // proses insert data
        $('#insert').on('click', function() {
            $.ajax({
                type: 'POST', // mengirim data dengan method POST
                url: 'insert.php', // url file proses insert data
                success: function(result) { // ketika proses insert data selesai
                    // jika berhasil
                    if (result === 'Sukses') {
                        // tampilkan jumlah antrian
                        $('#antrian').load('get_antrian.php').fadeIn('slow');
                    }
                },
            });
        });
        <?php
        if ($loket) {
        ?>
            // tampilkan informasi antrian
            $('#jumlah-antrian').load('get_jumlah_antrian.php');
            $('#antrian-sekarang').load('get_antrian_sekarang.php');
            $('#antrian-selanjutnya').load('get_antrian_selanjutnya.php');
            $('#sisa-antrian').load('get_sisa_antrian.php');

            // menampilkan data antrian menggunakan DataTables
            var table = $('#tabel-antrian').DataTable({
                "lengthChange": false, // non-aktifkan fitur "lengthChange"
                "searching": false, // non-aktifkan fitur "Search"
                "ajax": "get_antrian_table.php", // url file proses tampil data dari database
                // menampilkan data
                "columns": [{
                        "data": "no_antrian",
                        "width": '250px',
                        "className": 'text-center'
                    },
                    {
                        "data": "status",
                        "visible": false
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "searchable": false,
                        "width": '100px',
                        "className": 'text-center',
                        "render": function(data, type, row) {
                            // jika tidak ada data "status"
                            if (data["status"] === "") {
                                // sembunyikan button panggil
                                var btn = "-";
                            }
                            // jika data "status = 0"
                            else if (data["status"] === "0") {
                                // tampilkan button panggil
                                var btn = "<button class=\"btn btn-success btn-sm rounded-circle\"><i class=\"bi-mic-fill\"></i></button>";
                            }
                            // jika data "status = 1"
                            else if (data["status"] === "1") {
                                // tampilkan button ulangi panggilan
                                var btn = "<button class=\"btn btn-secondary btn-sm rounded-circle\"><i class=\"bi-mic-fill\"></i></button>";
                            };
                            return btn;
                        }
                    },
                ],
                "order": [
                    [0, "desc"] // urutkan data berdasarkan "no_antrian" secara descending
                ],
                "iDisplayLength": 10, // tampilkan 10 data per halaman
            });


            // panggilan antrian dan update data
            $('#tabel-antrian tbody').on('click', 'button', function() {
                // ambil data dari datatables 
                var data = table.row($(this).parents('tr')).data();
                // buat variabel untuk menampilkan data "id"
                var id = data["id"];
                // buat variabel untuk menampilkan audio bell antrian
                var bell = document.getElementById('tingtung');

                // mainkan suara bell antrian
                bell.pause();
                bell.currentTime = 0;
                bell.play();

                // set delay antara suara bell dengan suara nomor antrian
                var durasi_bell = (bell.duration && !isNaN(bell.duration)) ? bell.duration * 1000 : 1500;

                // mainkan suara nomor antrian (pakai Web Speech API bawaan browser)
                setTimeout(function() {
                    var teksSuara = "Nomor Antrian, " + data["no_antrian"] + ", menuju, loket, <?= $loket ?>";
                    var ucapan = new SpeechSynthesisUtterance(teksSuara);
                    ucapan.lang = "id-ID";
                    ucapan.rate = 0.9;
                    ucapan.pitch = 1;
                    ucapan.volume = 1;
                    window.speechSynthesis.cancel(); // hentikan ucapan sebelumnya jika masih berjalan
                    window.speechSynthesis.speak(ucapan);
                }, durasi_bell);

                // proses update data
                $.ajax({
                    type: "POST", // mengirim data dengan method POST
                    url: "update.php", // url file proses update data
                    data: {
                        id: id
                    } // tentukan data yang dikirim
                });
            });

            // auto reload data antrian setiap 1 detik untuk menampilkan data secara realtime
            setInterval(function() {
                $('#jumlah-antrian').load('get_jumlah_antrian.php').fadeIn("slow");
                $('#antrian-sekarang').load('get_antrian_sekarang.php').fadeIn("slow");
                $('#antrian-selanjutnya').load('get_antrian_selanjutnya.php').fadeIn("slow");
                $('#sisa-antrian').load('get_sisa_antrian.php').fadeIn("slow");
                table.ajax.reload(null, false);
            }, 1000);
        <?php
        }
        ?>

        $('#insert').on('click', function() {
            var petugas = $('#petugas').val();
            var petugasText = $('#petugas option:selected').text();

            if (petugas) {
                // Menampilkan nama petugas yang melayani di dalam div dengan id 'nama-petugas'
                $('#nama-petugas').text("Dilayani oleh : " + petugasText);
                // Lakukan proses pengambilan nomor antrian atau fungsi lainnya di sini
                console.log('Petugas yang dipilih:', petugas);
            } else {
                alert('Silakan pilih petugas yang melayani terlebih dahulu.');
            }
        });


    });

    function deleteData() {
        let text;
        if (confirm("Apakah anda yakin akan mereset database? hal ini mengakibatkan hilangnya semua data antrian") == true) {
            // pakai port
            window.location = 'clear_db.php';

            // tanpa pakai port
            // window.location = '<?= $base_url ?>/clear_db.php';
        } else {
            text = "You canceled!";
        }
    }

    function printContent(el) {
        var restorepage = $('body').html();
        var printcontent = $('#' + el).clone();

        // Tambahkan CSS untuk ukuran kertas A6
        var printStyle = `
            <style>
                @page {
                    size: A6; /* Atur ukuran kertas menjadi A6 */
                    margin: 10mm; /* Tambahkan margin sesuai kebutuhan */
                }
                body {
                    margin: 10;
                    padding: 10;
                    box-sizing: border-box;
                }
            </style>
        `;
        $('body').empty().html(printcontent);
        window.print();
        $('body').html(restorepage);
    }
</script>
</body>

</html>