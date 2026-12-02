<script type="text/javascript" src="js/tampilan.js"></script>
<div id="tabel_siswa">
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Keperluan</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Tanggal Kunjungan</th>
                </tr>
            </thead>
            <tbody id="myTable">
                <?php
                //date_default_timezone_set('Asia/Jakarta'); // Set zona waktu ke WIB (Waktu Indonesia Barat)
                include "koneksi.php";

                $page = '';
                if (isset($_POST["p"])) {
                    $record_per_page = $_POST["p"];
                } else {
                    $record_per_page = 5;
                }
                
                // Initialize variables to prevent undefined variable errors
                $one = $two = $thre = $four = '';
                
                if ($record_per_page == "5") {
                    $one = 'selected';
                } elseif ($record_per_page == "10") {
                    $two = 'selected';
                } elseif ($record_per_page == "50") {
                    $thre = 'selected';
                } elseif ($record_per_page == "100") {
                    $four = 'selected';
                }
                
                if (isset($_POST["page"])) {
                    $page = $_POST["page"];
                } else {
                    $page = 1;
                }
                $start_from = ($page - 1) * $record_per_page;

                $adjacents = "2";
                
                $query = "SELECT mitra.*, kunjungan_mitra.keperluan, kunjungan_mitra.tanggal, kunjungan_mitra.gambar FROM mitra RIGHT JOIN kunjungan_mitra ON mitra.id_mitra = kunjungan_mitra.id_mitra ORDER BY kunjungan_mitra.id DESC LIMIT $start_from, $record_per_page";
                $ambildata = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
                $jumlah = mysqli_num_rows($ambildata);
                $no = $start_from + 1;

                while ($a = mysqli_fetch_assoc($ambildata)) {
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td class="text-center" style="width:80px">
                            <img src="<?php echo "upload/" . $a['gambar']; ?>" class="img-thumbnail mx-auto d-block"
                                alt="Foto Mitra" style="width:70px; height:70px; object-fit:cover;">
                        </td>
                        <td class="text-left"><?php echo $a['nama']; ?></td>
                        <td class="text-center"><?php echo $a['nik']; ?></td>
                        <td class="text-left"><?php echo $a['keperluan']; ?></td>
                        <td class="text-center"><?php echo $a['nohp']; ?></td>
                        <td class="text-left"><?php echo $a['email']; ?></td>
                        <td class="text-left"><?php echo $a['alamat']; ?></td>
                        <td class="text-center"><?php echo date('d-m-Y H:i', strtotime($a['tanggal'])); ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-lg-9 hidden-xs">
            <ul class="pagination pagination-sm">
                <?php
                $page_result = mysqli_query($koneksi, "SELECT * FROM kunjungan_mitra order by id DESC");
                $total_records = mysqli_num_rows($page_result);
                $total_pages = ceil($total_records / $record_per_page);
                $second_last = $total_pages - 1;
                
                // Initialize all pagination variables
                $nmr = '';
                $first = '';
                $prev = '';
                $first1 = '';
                $first2 = '';
                $titik2 = '';
                $titik = '';
                $sebelum_last = '';
                $last1 = '';
                $next = '';
                $last = '';
                $titik3 = '';
                
                // Previous button
                if ($page > 1) {
                    $link = $page - 1;
                    $prev = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $link . "' data-records='" . $record_per_page . "'> &lsaquo;&lsaquo;</a></li>";
                } else {
                    $prev = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>&lsaquo;&lsaquo;</a></li>";
                }
                
                // Page numbers
                if ($total_pages <= 10) {
                    for ($i = 1; $i <= $total_pages; $i++) {
                        if ($i == $page) {
                            $nmr .= "<li class='page-item active'><a href='javascript:void(0);' class='page-link'> $i</a></li>";
                        } else {
                            $nmr .= "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $i . "' data-records='" . $record_per_page . "'>" . $i . "</a></li>";
                        }
                    }
                } else {
                    if ($page <= 4) {
                        for ($i = 1; $i <= 8; $i++) {
                            if ($i == $page) {
                                $nmr .= "<li class='page-item active'><a href='javascript:void(0);' class='page-link'> $i</a></li>";
                            } else {
                                $nmr .= "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $i . "' data-records='" . $record_per_page . "'>" . $i . "</a></li>";
                            }
                        }
                        $titik = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>...</a></li>";
                        $sebelum_last = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $second_last . "' data-records='" . $record_per_page . "'>" . $second_last . "</a></li>";
                        $last1 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $total_pages . "' data-records='" . $record_per_page . "'>" . $total_pages . "</a></li>";
                    } else if ($page > 4 && $page < $total_pages - 4) {
                        $first1 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='1' data-records='" . $record_per_page . "'>1</a></li>";
                        $first2 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='2' data-records='" . $record_per_page . "'>2</a></li>";
                        $titik2 = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>...</a></li>";
                        for ($i = $page - $adjacents; $i <= $page + $adjacents; $i++) {
                            if ($i == $page) {
                                $nmr .= "<li class='page-item active'><a href='javascript:void(0);' class='page-link'> $i</a></li>";
                            } else {
                                $nmr .= "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $i . "' data-records='" . $record_per_page . "'>" . $i . "</a></li>";
                            }
                        }
                        $titik = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>...</a></li>";
                        $sebelum_last = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $second_last . "' data-records='" . $record_per_page . "'>" . $second_last . "</a></li>";
                        $last1 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $total_pages . "' data-records='" . $record_per_page . "'>" . $total_pages . "</a></li>";
                    } else {
                        $first1 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='1' data-records='" . $record_per_page . "'>1</a></li>";
                        $first2 = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='2' data-records='" . $record_per_page . "'>2</a></li>";
                        $titik3 = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>...</a></li>";
                        for ($i = $total_pages - 6; $i <= $total_pages; $i++) {
                            if ($i == $page) {
                                $nmr .= "<li class='page-item active'><a href='javascript:void(0);' class='page-link'> $i</a></li>";
                            } else {
                                $nmr .= "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $i . "' data-records='" . $record_per_page . "'>" . $i . "</a></li>";
                            }
                        }
                    }
                }
                
                // Next button
                if ($page < $total_pages) {
                    $link = $page + 1;
                    $next = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $link . "' data-records='" . $record_per_page . "'>&rsaquo;&rsaquo;</a></li>";
                    $last = "<li class='page-item'><a href='javascript:void(0);' class='page-link pagination-link' data-page='" . $total_pages . "' data-records='" . $record_per_page . "'> Last</a></li>";
                } else {
                    $next = "<li class='page-item disabled'><a href='javascript:void(0);' class='page-link'>&rsaquo;&rsaquo;</a></li>";
                }
                
                echo $first . $prev . $first1 . $first2 . $titik2 . $titik3 . $nmr . $titik . $sebelum_last . $last1 . $next . $last;
                ?>
            </ul>
        </div>

        <div class="col-lg-3" style="margin-right:-20px">
            <div class="form-group">
                <select class="custom-select-sm" id="location">
                    <?php
                    echo "
                    <option value='5' $one>5</option>
                    <option value='10' $two>10</option>
                    <option value='50' $thre>50</option>
                    <option value='100' $four>100</option>"; ?>
                </select>
                <small class="text-muted-sm">Tampil <?php echo $jumlah; ?> dari <?php echo $total_records; ?></small>
            </div>
        </div>
    </div>
</div>

<style>
.loading-overlay {
    position: relative;
}
.loading-overlay::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    z-index: 10;
    display: none;
}
.loading-overlay.loading::before {
    display: block;
}
.loading-spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 11;
    display: none;
}
.loading-overlay.loading .loading-spinner {
    display: block;
}
.fade-transition {
    transition: opacity 0.3s ease-in-out;
}
.fade-out {
    opacity: 0.5;
}
</style>

<script>
$(document).ready(function() {
    // Add loading spinner HTML
    if ($('.loading-spinner').length === 0) {
        $('#tabel_siswa').addClass('loading-overlay').append('<div class="loading-spinner"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
    }
    
    // Handle pagination clicks
    $(document).on('click', '.pagination-link', function(e) {
        e.preventDefault();
        var page = $(this).data('page');
        var records = $(this).data('records');
        var $container = $('#tabel_siswa');
        
        // Save current scroll position
        var scrollPosition = $(window).scrollTop();
        var containerOffset = $container.offset().top;
        
        // Show loading state
        $container.addClass('loading fade-transition fade-out');
        
        $.ajax({
            url: 'tampil.php',
            type: 'POST',
            data: {
                page: page,
                p: records
            },
            beforeSend: function() {
                // Optional: disable pagination buttons during loading
                $('.pagination-link').prop('disabled', true);
            },
            success: function(response) {
                // Small delay for smooth transition
                setTimeout(function() {
                    $container.removeClass('loading fade-out');
                    $container.html(response);
                    // Re-add the loading overlay for next use
                    $container.addClass('loading-overlay').append('<div class="loading-spinner"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
                    
                    // Restore scroll position
                    // Check if user was viewing the table area
                    if (scrollPosition >= containerOffset - 100) {
                        $(window).scrollTop(scrollPosition);
                    }
                }, 150);
            },
            error: function() {
                $container.removeClass('loading fade-out');
                alert('Error loading data');
                // Restore scroll position even on error
                $(window).scrollTop(scrollPosition);
            },
            complete: function() {
                $('.pagination-link').prop('disabled', false);
            }
        });
    });
    
    // Handle records per page change
    $(document).on('change', '#location', function() {
        var records = $(this).val();
        var $container = $('#tabel_siswa');
        
        // Save current scroll position
        var scrollPosition = $(window).scrollTop();
        var containerOffset = $container.offset().top;
        
        // Show loading state
        $container.addClass('loading fade-transition fade-out');
        
        $.ajax({
            url: 'tampil.php',
            type: 'POST',
            data: {
                page: 1,
                p: records
            },
            beforeSend: function() {
                $('#location').prop('disabled', true);
            },
            success: function(response) {
                setTimeout(function() {
                    $container.removeClass('loading fade-out');
                    $container.html(response);
                    // Re-add the loading overlay for next use
                    $container.addClass('loading-overlay').append('<div class="loading-spinner"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');
                    
                    // Restore scroll position
                    if (scrollPosition >= containerOffset - 100) {
                        $(window).scrollTop(scrollPosition);
                    }
                }, 150);
            },
            error: function() {
                $container.removeClass('loading fade-out');
                alert('Error loading data');
                // Restore scroll position even on error
                $(window).scrollTop(scrollPosition);
            },
            complete: function() {
                $('#location').prop('disabled', false);
            }
        });
    });
});
</script>