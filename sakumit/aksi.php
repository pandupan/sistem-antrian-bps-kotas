<?php 
include 'koneksi.php';

$nik = $_POST['nik'];
$keperluan = $_POST['keperluan'];
$keperluan_lain = $_POST['keperluan_lain'];
if ($keperluan == "Lainnya") {
   $keperluan = $keperluan_lain;
}
$img = $_POST['img'];

$query = "SELECT id_mitra FROM mitra WHERE nik = $nik";
$result = mysqli_fetch_assoc(mysqli_query($koneksi, $query));
$id_mitra = $result['id_mitra'];

if (strpos($img, 'data:image/png;base64') === 0) {

      $img = str_replace('data:image/png;base64,', '', $img);
      $img = str_replace(' ', '+', $img);
      $data = base64_decode($img);
      $file = 'upload/'.date("YmdHis").'.png';
	   $img_name=date("YmdHis").'.png';
	   $time=date('Y-m-d, H:i:s');
   
      if (file_put_contents($file, $data)) {
         echo "The canvas was saved as $file.";
         $sql="INSERT INTO kunjungan_mitra (tanggal, id_mitra, keperluan, gambar) VALUES ('$time' ,'$id_mitra','$keperluan','$img_name')";
		if (mysqli_query($koneksi,$sql)) {
         echo "New record created successfully";
      } else {
         echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
      }
      } else {
         echo 'The canvas could not be saved.';
      }   

   }

?>