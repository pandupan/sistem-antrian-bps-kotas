<?php
include 'koneksi.php';
 
$query = mysqli_query($conn, "SELECT * FROM mitra WHERE nik='".mysqli_escape_string($conn, $_POST['nik'])."'");
$data = mysqli_fetch_array($query);
 
echo json_encode($data);