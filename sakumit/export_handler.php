<?php
require_once 'koneksi.php';

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Function to sanitize filename
function sanitizeFilename($filename) {
    return preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename);
}

// Function to format tanggal Indonesia
function formatTanggalIndo($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    try {
        $date = new DateTime($tanggal);
        return $date->format('d') . ' ' . $bulan[(int)$date->format('m')] . ' ' . $date->format('Y');
    } catch (Exception $e) {
        return $tanggal; // Return original if format fails
    }
}

// Check if POST request
if ($_POST) {
    $action = $_POST['action'] ?? '';
    $tanggal_dari = $_POST['tanggal_dari'] ?? '';
    $tanggal_sampai = $_POST['tanggal_sampai'] ?? '';
    $filter_keperluan = $_POST['filter_keperluan'] ?? '';
    $export_type = $_POST['type'] ?? '';
    
    // Validate dates
    if (empty($tanggal_dari) || empty($tanggal_sampai)) {
        die('Tanggal tidak boleh kosong');
    }
    
    // Check database connection
    if (!$koneksi) {
        die('Database connection failed');
    }
    
    if ($koneksi->connect_error) {
        die('Database connection error: ' . $koneksi->connect_error);
    }
    
    // Test if tables exist and get their structure
    $test_query = "SHOW TABLES LIKE 'kunjungan_mitra'";
    $test_result = $koneksi->query($test_query);
    if ($test_result->num_rows == 0) {
        die('Table kunjungan_mitra not found');
    }
    
    $test_query = "SHOW TABLES LIKE 'mitra'";
    $test_result = $koneksi->query($test_query);
    if ($test_result->num_rows == 0) {
        die('Table mitra not found');
    }
    
    // Get column information from mitra table
    $columns_query = "SHOW COLUMNS FROM mitra";
    $columns_result = $koneksi->query($columns_query);
    $mitra_columns = [];
    while ($col = $columns_result->fetch_assoc()) {
        $mitra_columns[] = $col['Field'];
    }
    
    // Get column information from kunjungan_mitra table
    $columns_query = "SHOW COLUMNS FROM kunjungan_mitra";
    $columns_result = $koneksi->query($columns_query);
    $kunjungan_columns = [];
    while ($col = $columns_result->fetch_assoc()) {
        $kunjungan_columns[] = $col['Field'];
    }
    
    // Determine the correct ID column names
    $mitra_id_col = 'id';
    if (in_array('id_mitra', $mitra_columns)) {
        $mitra_id_col = 'id_mitra';
    } elseif (in_array('mitra_id', $mitra_columns)) {
        $mitra_id_col = 'mitra_id';
    } elseif (!in_array('id', $mitra_columns)) {
        // If no standard ID column found, use the first column
        $mitra_id_col = $mitra_columns[0] ?? 'id';
    }
    
    $kunjungan_id_col = 'id_mitra';
    if (in_array('mitra_id', $kunjungan_columns)) {
        $kunjungan_id_col = 'mitra_id';
    } elseif (!in_array('id_mitra', $kunjungan_columns)) {
        // Try to find any column that might reference mitra
        foreach ($kunjungan_columns as $col) {
            if (strpos(strtolower($col), 'mitra') !== false) {
                $kunjungan_id_col = $col;
                break;
            }
        }
    }
    
    // Check if required columns exist in mitra table
    $required_mitra_cols = ['nik', 'nama', 'alamat', 'nohp', 'email'];
    $available_mitra_cols = [];
    
    foreach ($required_mitra_cols as $col) {
        if (in_array($col, $mitra_columns)) {
            $available_mitra_cols[$col] = "m.{$col}";
        } else {
            // Try alternative column names
            $alternatives = [
                'nik' => ['no_ktp', 'nomor_ktp', 'ktp'],
                'nama' => ['name', 'nama_lengkap', 'full_name'],
                'alamat' => ['address', 'alamat_lengkap'],
                'nohp' => ['no_hp', 'phone', 'telepon', 'hp'],
                'email' => ['email_address', 'mail']
            ];
            
            $found = false;
            if (isset($alternatives[$col])) {
                foreach ($alternatives[$col] as $alt) {
                    if (in_array($alt, $mitra_columns)) {
                        $available_mitra_cols[$col] = "m.{$alt}";
                        $found = true;
                        break;
                    }
                }
            }
            
            if (!$found) {
                $available_mitra_cols[$col] = "'' as {$col}"; // Empty string if column not found
            }
        }
    }
    
    // Check if required columns exist in kunjungan_mitra table
    $required_kunjungan_cols = ['keperluan', 'tanggal'];
    $available_kunjungan_cols = [];
    
    foreach ($required_kunjungan_cols as $col) {
        if (in_array($col, $kunjungan_columns)) {
            $available_kunjungan_cols[$col] = "km.{$col}";
        } else {
            // Try alternative column names
            $alternatives = [
                'keperluan' => ['purpose', 'tujuan', 'maksud'],
                'tanggal' => ['date', 'waktu', 'timestamp', 'created_at']
            ];
            
            $found = false;
            if (isset($alternatives[$col])) {
                foreach ($alternatives[$col] as $alt) {
                    if (in_array($alt, $kunjungan_columns)) {
                        $available_kunjungan_cols[$col] = "km.{$alt}";
                        $found = true;
                        break;
                    }
                }
            }
            
            if (!$found) {
                $available_kunjungan_cols[$col] = "'' as {$col}"; // Empty string if column not found
            }
        }
    }
    
    // Build query with available columns
    $query = "SELECT 
                {$available_mitra_cols['nik']}, 
                {$available_mitra_cols['nama']}, 
                {$available_mitra_cols['alamat']}, 
                {$available_mitra_cols['nohp']}, 
                {$available_mitra_cols['email']},
                {$available_kunjungan_cols['keperluan']},
                {$available_kunjungan_cols['tanggal']}
              FROM kunjungan_mitra km
              INNER JOIN mitra m ON km.{$kunjungan_id_col} = m.{$mitra_id_col}
              WHERE DATE({$available_kunjungan_cols['tanggal']}) BETWEEN ? AND ?";
    
    $params = [$tanggal_dari, $tanggal_sampai];
    
    if (!empty($filter_keperluan)) {
        $query .= " AND {$available_kunjungan_cols['keperluan']} = ?";
        $params[] = $filter_keperluan;
    }
    
    $query .= " ORDER BY {$available_kunjungan_cols['tanggal']} DESC";
    
    // Prepare and execute query with better error handling
    $stmt = $koneksi->prepare($query);
    if (!$stmt) {
        // If JOIN fails, try simple query from kunjungan_mitra only
        error_log('JOIN query failed, trying fallback query');
        
        $fallback_query = "SELECT 
                            '' as nik,
                            '' as nama,
                            '' as alamat,
                            '' as nohp,
                            '' as email,
                            keperluan,
                            tanggal
                          FROM kunjungan_mitra
                          WHERE DATE(tanggal) BETWEEN ? AND ?";
        
        if (!empty($filter_keperluan)) {
            $fallback_query .= " AND keperluan = ?";
        }
        
        $fallback_query .= " ORDER BY tanggal DESC";
        
        $stmt = $koneksi->prepare($fallback_query);
        
        if (!$stmt) {
            // More detailed error information
            $error_msg = 'Both queries failed. ';
            $error_msg .= 'MySQL Error: ' . $koneksi->error . ' ';
            $error_msg .= 'MySQL Error Code: ' . $koneksi->errno . ' ';
            $error_msg .= 'Original Query: ' . $query . ' ';
            $error_msg .= 'Fallback Query: ' . $fallback_query;
            
            error_log($error_msg); // Log the error
            die('Database error occurred. Please check server logs or table structure.');
        }
    }
    
    // Bind parameters dynamically
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    
    if (!$stmt->execute()) {
        die('Query execution failed: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    // Handle preview action  
    if ($action === 'preview') {
        header('Content-Type: application/json');
        echo json_encode(['count' => $result->num_rows]);
        exit;
    }
    
    // Debug action to see table structure and query
    if ($action === 'debug') {
        header('Content-Type: application/json');
        echo json_encode([
            'mitra_columns' => $mitra_columns,
            'kunjungan_columns' => $kunjungan_columns,
            'mitra_id_col' => $mitra_id_col,
            'kunjungan_id_col' => $kunjungan_id_col,
            'available_mitra_cols' => $available_mitra_cols,
            'available_kunjungan_cols' => $available_kunjungan_cols,
            'final_query' => $query
        ]);
        exit;
    }
    
    // Handle export action
    if ($action === 'export') {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'nik' => $row['nik'] ?? '',
                'nama' => $row['nama'] ?? '',
                'alamat' => $row['alamat'] ?? '',
                'nohp' => $row['nohp'] ?? '',
                'email' => $row['email'] ?? '',
                'keperluan' => $row['keperluan'] ?? '',
                'tanggal' => $row['tanggal'] ?? ''
            ];
        }
        
        if (empty($data)) {
            echo '<script>alert("Tidak ada data ditemukan untuk rentang tanggal yang dipilih"); window.close();</script>';
            exit;
        }
        
        // Generate filename
        $filename_base = 'Data_Tamu_' . str_replace('-', '', $tanggal_dari) . '_to_' . str_replace('-', '', $tanggal_sampai);
        
        switch ($export_type) {
            case 'excel':
                exportToExcel($data, $filename_base, $tanggal_dari, $tanggal_sampai, $filter_keperluan);
                break;
            case 'word':
                exportToWord($data, $filename_base, $tanggal_dari, $tanggal_sampai, $filter_keperluan);
                break;
            default:
                die('Invalid export type');
        }
    }
    
    $stmt->close();
}

// Function to export to Excel (CSV format)
function exportToExcel($data, $filename_base, $tanggal_dari, $tanggal_sampai, $filter_keperluan) {
    // Clear any previous output
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    $filename = sanitizeFilename($filename_base) . '.xls';
    
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Expires: 0');
    
    // Create HTML table for Excel
    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    echo '<head>';
    echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
    echo '<style>';
    echo 'table { border-collapse: collapse; width: 100%; }';
    echo 'th, td { border: 1px solid #000; padding: 5px; text-align: left; }';
    echo 'th { background-color: #4287f5; color: white; font-weight: bold; }';
    echo '.nik { mso-number-format:"\\@"; }'; // Format NIK sebagai text
    echo '</style>';
    echo '</head>';
    echo '<body>';
    
    // Header info
    echo '<table>';
    echo '<tr><td colspan="9" style="font-weight: bold; font-size: 14pt; text-align: center;">LAPORAN DATA TAMU BPS KOTA TASIKMALAYA</td></tr>';
    echo '<tr><td colspan="9" style="font-weight: bold;">Periode: ' . formatTanggalIndo($tanggal_dari) . ' s/d ' . formatTanggalIndo($tanggal_sampai) . '</td></tr>';
    if (!empty($filter_keperluan)) {
        echo '<tr><td colspan="9" style="font-weight: bold;">Filter Keperluan: ' . htmlspecialchars($filter_keperluan, ENT_QUOTES, 'UTF-8') . '</td></tr>';
    }
    echo '<tr><td colspan="9" style="font-weight: bold;">Dicetak pada: ' . date('d-m-Y H:i:s') . '</td></tr>';
    echo '<tr><td colspan="9" style="font-weight: bold;">Total Data: ' . count($data) . ' record</td></tr>';
    echo '<tr><td colspan="9"></td></tr>'; // Empty row
    
    // Column headers
    echo '<tr style="background-color: #4287f5; color: white; font-weight: bold;">';
    echo '<td>No</td>';
    echo '<td>NIK</td>';
    echo '<td>Nama</td>';
    echo '<td>Alamat</td>';
    echo '<td>No HP</td>';
    echo '<td>Email</td>';
    echo '<td>Keperluan</td>';
    echo '<td>Tanggal</td>';
    echo '<td>Waktu</td>';
    echo '</tr>';
    
    // Data rows
    $no = 1;
    foreach ($data as $row) {
        try {
            $datetime = new DateTime($row['tanggal']);
            $tanggal_formatted = $datetime->format('d/m/Y');
            $waktu_formatted = $datetime->format('H:i:s');
        } catch (Exception $e) {
            $tanggal_formatted = date('d/m/Y', strtotime($row['tanggal']));
            $waktu_formatted = date('H:i:s', strtotime($row['tanggal']));
        }
        
        echo '<tr>';
        echo '<td>' . $no++ . '</td>';
        // Format NIK sebagai text untuk mencegah scientific notation
        echo '<td class="nik" style="mso-number-format:\\@;">' . htmlspecialchars($row['nik'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['nohp'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['keperluan'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . $tanggal_formatted . '</td>';
        echo '<td>' . $waktu_formatted . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    echo '</body>';
    echo '</html>';
    exit;
}

// Function to export to Word (HTML format) - FIXED VERSION
function exportToWord($data, $filename_base, $tanggal_dari, $tanggal_sampai, $filter_keperluan) {
    // Clear any previous output
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    $filename = sanitizeFilename($filename_base) . '.doc';
    
    header('Content-Type: application/msword; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Expires: 0');
    
    // Start HTML document with proper encoding
    echo '<!DOCTYPE html>';
    echo '<html>';
    echo '<head>';
    echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
    echo '<title>Data Tamu BPS</title>';
    echo '<style>';
    echo 'body { font-family: Arial, sans-serif; margin: 15px; }';
    echo 'table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 9pt; table-layout: fixed; }';
    echo 'th, td { border: 1px solid #000; padding: 4px; text-align: left; vertical-align: top; word-wrap: break-word; }';
    echo 'th { background-color: #4287f5; color: white; font-weight: bold; text-align: center; }';
    echo '.header { text-align: center; margin-bottom: 20px; }';
    echo '.info { margin-bottom: 15px; font-size: 10pt; }';
    echo 'h2 { font-size: 14pt; margin: 10px 0; }';
    echo '.col-no { width: 4%; }';
    echo '.col-nik { width: 10%; }';
    echo '.col-nama { width: 12%; }';
    echo '.col-alamat { width: 16%; }';
    echo '.col-hp { width: 9%; }';
    echo '.col-email { width: 12%; }';
    echo '.col-keperluan { width: 14%; }';
    echo '.col-tanggal { width: 8%; }';
    echo '.col-waktu { width: 8%; }'; // Pastikan width cukup
    echo '</style>';
    echo '</head>';
    echo '<body>';
    
    // Document header
    echo '<div class="header">';
    echo '<h2>LAPORAN DATA TAMU<br>BPS KOTA TASIKMALAYA</h2>';
    echo '</div>';
    
    // Document info
    echo '<div class="info">';
    echo '<p><strong>Periode:</strong> ' . formatTanggalIndo($tanggal_dari) . ' s/d ' . formatTanggalIndo($tanggal_sampai) . '</p>';
    if (!empty($filter_keperluan)) {
        echo '<p><strong>Filter Keperluan:</strong> ' . htmlspecialchars($filter_keperluan, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    echo '<p><strong>Dicetak pada:</strong> ' . date('d-m-Y H:i:s') . '</p>';
    echo '<p><strong>Total Data:</strong> ' . count($data) . ' record</p>';
    echo '</div>';
    
    // Data table
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th class="col-no">No</th>';
    echo '<th class="col-nik">NIK</th>';
    echo '<th class="col-nama">Nama</th>';
    echo '<th class="col-alamat">Alamat</th>';
    echo '<th class="col-hp">No HP</th>';
    echo '<th class="col-email">Email</th>';
    echo '<th class="col-keperluan">Keperluan</th>';
    echo '<th class="col-tanggal">Tanggal</th>';
    echo '<th class="col-waktu">Waktu</th>'; // Pastikan header waktu ada
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    $no = 1;
    foreach ($data as $row) {
        // Perbaikan parsing tanggal dan waktu
        $tanggal_formatted = '-';
        $waktu_formatted = '-';
        
        // Debug: Cek struktur data
        // Uncomment baris berikut untuk debugging
        // error_log("Row data: " . print_r($row, true));
        
        if (!empty($row['tanggal'])) {
            try {
                $datetime = null;
                
                // Format standar MySQL datetime (YYYY-MM-DD HH:MM:SS)
                if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $row['tanggal'])) {
                    $datetime = new DateTime($row['tanggal']);
                }
                // Format tanggal saja (YYYY-MM-DD)
                elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $row['tanggal'])) {
                    $datetime = new DateTime($row['tanggal']);
                }
                // Format DD/MM/YYYY HH:MM:SS
                elseif (preg_match('/^\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}:\d{2}$/', $row['tanggal'])) {
                    $datetime = DateTime::createFromFormat('d/m/Y H:i:s', $row['tanggal']);
                }
                // Format DD/MM/YYYY
                elseif (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $row['tanggal'])) {
                    $datetime = DateTime::createFromFormat('d/m/Y', $row['tanggal']);
                }
                // Coba parsing otomatis
                else {
                    $datetime = new DateTime($row['tanggal']);
                }
                
                if ($datetime && $datetime !== false) {
                    $tanggal_formatted = $datetime->format('d/m/Y');
                    $time_part = $datetime->format('H:i:s');
                    
                    // Jika ada waktu yang valid (bukan 00:00:00)
                    if ($time_part !== '00:00:00') {
                        $waktu_formatted = $datetime->format('H:i');
                    }
                }
                
            } catch (Exception $e) {
                // Fallback menggunakan strtotime
                $timestamp = strtotime($row['tanggal']);
                if ($timestamp !== false) {
                    $tanggal_formatted = date('d/m/Y', $timestamp);
                    $time_part = date('H:i:s', $timestamp);
                    
                    if ($time_part !== '00:00:00') {
                        $waktu_formatted = date('H:i', $timestamp);
                    }
                }
            }
        }
        
        // Cek apakah ada kolom waktu terpisah dengan berbagai nama yang mungkin
        $possible_time_columns = ['waktu', 'jam', 'time', 'waktu_kunjungan', 'jam_kunjungan'];
        
        foreach ($possible_time_columns as $time_col) {
            if (isset($row[$time_col]) && !empty($row[$time_col]) && trim($row[$time_col]) !== '') {
                // Jika waktu belum diset atau masih default
                if ($waktu_formatted === '-' || $waktu_formatted === '00:00') {
                    $time_value = trim($row[$time_col]);
                    
                    // Validasi format waktu
                    if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $time_value)) {
                        $waktu_formatted = $time_value;
                        if (strlen($time_value) > 5) {
                            // Hapus detik jika ada
                            $waktu_formatted = substr($time_value, 0, 5);
                        }
                    } else {
                        // Coba parsing waktu
                        $time_parsed = strtotime($time_value);
                        if ($time_parsed !== false) {
                            $waktu_formatted = date('H:i', $time_parsed);
                        } else {
                            $waktu_formatted = htmlspecialchars($time_value, ENT_QUOTES, 'UTF-8');
                        }
                    }
                }
                break; // Keluar dari loop jika sudah menemukan waktu
            }
        }
        
        // Jika tanggal kosong, coba dari kolom tanggal lain
        if ($tanggal_formatted === '-') {
            $possible_date_columns = ['tgl', 'tanggal_kunjungan', 'date', 'created_at', 'tgl_input'];
            
            foreach ($possible_date_columns as $date_col) {
                if (isset($row[$date_col]) && !empty($row[$date_col])) {
                    try {
                        $datetime = new DateTime($row[$date_col]);
                        $tanggal_formatted = $datetime->format('d/m/Y');
                        
                        if ($waktu_formatted === '-') {
                            $time_part = $datetime->format('H:i:s');
                            if ($time_part !== '00:00:00') {
                                $waktu_formatted = $datetime->format('H:i');
                            }
                        }
                        break;
                    } catch (Exception $e) {
                        continue;
                    }
                }
            }
        }
        
        echo '<tr>';
        echo '<td class="col-no" style="text-align: center;">' . $no++ . '</td>';
        echo '<td class="col-nik">' . htmlspecialchars($row['nik'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-nama">' . htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-alamat">' . htmlspecialchars($row['alamat'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-hp">' . htmlspecialchars($row['nohp'] ?? $row['no_hp'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-email">' . htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-keperluan">' . htmlspecialchars($row['keperluan'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td class="col-tanggal" style="text-align: center;">' . $tanggal_formatted . '</td>';
        echo '<td class="col-waktu" style="text-align: center;">' . $waktu_formatted . '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    
    echo '</body>';
    echo '</html>';
    exit;
}

// Fungsi helper untuk debugging - bisa dihapus setelah selesai
function debugTableStructure($data) {
    if (!empty($data)) {
        error_log("Available columns: " . implode(', ', array_keys($data[0])));
        error_log("First row sample: " . print_r($data[0], true));
    }
}


?>($row['nik'], ENT_QUOTES, 'UTF-8') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nohp'], ENT_QUOTES, 'UTF-8') . '</td>';
        $html .= '<td style="word-break: break-all; font-size: 7px;">' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . '</td>';
        $html .= '<td>' . htmlspecialchars