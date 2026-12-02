<?php

//membuat koneksi ke database
$koneksi = mysqli_connect("10.132.78.201:80","root","","latihan");

//variabel nim yang dikirimkan form.php
$nik1 = $_GET['nik'];

//mengambil data
$query = mysqli_query($koneksi, "SELECT * FROM mitra where nik='$nik'");
$mitra = mysqli_fetch_array($query);
$dmitra = array(
            'nama'      =>  @$mitra['nama'],
            'alamat'     =>  @$mitra['alamat'],
            'nohp'     =>  @$mitra['nohp'],
            'email'     =>  @$mitra['email'],
            //'pesan'     =>  @$dmitra['pesan'],
        );

//tampil data
echo json_encode($dmitra);
?>