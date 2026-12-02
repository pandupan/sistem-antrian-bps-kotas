<?php
include 'koneksi.php';

$records_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start_from = ($page - 1) * $records_per_page;

// Initialize date variables with default empty values
$dari = '';
$sampai = '';

// Check if date parameters are set before using them
if (isset($_GET['dariTanggal']) && isset($_GET['sampaiTanggal']) && !empty($_GET['dariTanggal']) && !empty($_GET['sampaiTanggal'])) {
    $dari = mysqli_real_escape_string($koneksi, $_GET['dariTanggal']);
    $sampai = mysqli_real_escape_string($koneksi, $_GET['sampaiTanggal']);
    $query = "SELECT * FROM tamu WHERE tanggal >= '$dari' AND tanggal <= '$sampai' ORDER BY id DESC LIMIT $start_from, $records_per_page";
} else {
    $query = "SELECT * FROM tamu ORDER BY id DESC LIMIT $start_from, $records_per_page";
}

$selected_data = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
?>


<div id="print" class="w-full px-4 lg:px-6 xl:px-8">
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-300">
        <table class="table-auto min-w-full w-full border-collapse bg-white">
            <thead class="bg-gray-100 text-xs">
                <tr class="text-left">
                    <th class="border px-1 py-1 text-center w-10">No</th>
                    <th class="border px-1 py-1 w-14">Foto</th>
                    <th class="border px-1 py-1 max-w-xs truncate">Nama</th>
                    <th class="border px-1 py-1 max-w-xs truncate">Keperluan</th>
                    <th class="border px-1 py-1 max-w-[80px] truncate">Pekerjaan</th>
                    <th class="border px-1 py-1 max-w-[100px] truncate">No HP</th>
                    <th class="border px-1 py-1 max-w-[120px] truncate">Instansi</th>
                    <th class="border px-1 py-1 max-w-[120px] truncate">Email</th>
                    <th class="border px-1 py-1 max-w-xs truncate">Alamat</th>
                    <th class="border px-1 py-1 max-w-xs truncate">Tanggal Kunjungan</th>
                    <th class="border px-1 py-1 w-14 text-center hidden">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-xs">
                <?php
                $row = $start_from + 1;
                while ($data = mysqli_fetch_assoc($selected_data)) {
                ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="border px depre-1 py-1 text-center"><?php echo $row++; ?></td>
                        <td class="border px-1 py-1 flex justify-center">
                            <img class="h-8 w-8 object-cover border rounded-md" src="<?php echo "upload/" . $data['gambar']; ?>" alt="Foto">
                        </td>
                        <td class="border px-1 py-1 truncate max-w-xs"><?php echo htmlspecialchars($data['nama']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-xs"><?php echo htmlspecialchars($data['keperluan']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-[80px]"><?php echo htmlspecialchars($data['pekerjaan']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-[100px]"><?php echo htmlspecialchars($data['no_hp']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-[120px]"><?php echo htmlspecialchars($data['instansi']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-[120px]"><?php echo htmlspecialchars($data['email']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-xs"><?php echo htmlspecialchars($data['alamat']); ?></td>
                        <td class="border px-1 py-1 truncate max-w-xs"><?php echo htmlspecialchars($data['tanggal']); ?></td>
                        <td class="border px-1 py-1 text-center">
                            <button type="button" class="btn_hapus hidden">
                                <i class="fa-solid fa-trash-can text-xl text-gray-200 hover:text-red-600"></i>
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="flex justify-center mt-6">
    <ul class="flex space-x-2">
        <?php
        // Adjust the total count query based on date filters
        if (!empty($dari) && !empty($sampai)) {
            $query = "SELECT COUNT(*) AS total FROM tamu WHERE tanggal >= '$dari' AND tanggal <= '$sampai'";
        } else {
            $query = "SELECT COUNT(*) AS total FROM tamu";
        }
        $result = mysqli_fetch_assoc(mysqli_query($koneksi, $query));
        $total_records = $result['total'];
        $total_pages = ceil($total_records / $records_per_page);

        if ($page > 1) {
            $prev_page = $page - 1;
            if (!empty($dari) && !empty($sampai)) {
                echo "<li><a href='?dariTanggal=$dari&sampaiTanggal=$sampai&page=1' class='px-3 py-1 border rounded text-blue-600 hover:bg-blue-600 hover:text-white'>First</a></li>";
                echo "<li><a href='?dariTanggal=$dari&sampaiTanggal=$sampai&page=$prev_page' class='px-3 py-1 border rounded text-gray-600 hover:bg-gray-300'>«</a></li>";
            } else {
                echo "<li><a href='?page=1' class='px-3 py-1 border rounded text-blue-600 hover:bg-blue-600 hover:text-white'>First</a></li>";
                echo "<li><a href='?page=$prev_page' class='px-3 py-1 border rounded text-gray-600 hover:bg-gray-300'>«</a></li>";
            }
        }

        echo "<li class='px-3 py-1 border rounded bg-gray-200'>$page</li>";

        if ($page < $total_pages) {
            $next_page = $page + 1;
            if (!empty($dari) && !empty($sampai)) {
                echo "<li><a href='?dariTanggal=$dari&sampaiTanggal=$sampai&page=$next_page' class='px-3 py-1 border rounded text-gray-600 hover:bg-gray-300'>»</a></li>";
                echo "<li><a href='?dariTanggal=$dari&sampaiTanggal=$sampai&page=$total_pages' class='px-3 py-1 border rounded text-blue-600 hover:bg-blue-600 hover:text-white'>Last</a></li>";
            } else {
                echo "<li><a href='?page=$next_page' class='px-3 py-1 border rounded text-gray-600 hover:bg-gray-300'>»</a></li>";
                echo "<li><a href='?page=$total_pages' class='px-3 py-1 border rounded text-blue-600 hover:bg-blue-600 hover:text-white'>Last</a></li>";
            }
        }
        ?>
    </ul>
</div>

<script src="js/tampilan.js"></script>