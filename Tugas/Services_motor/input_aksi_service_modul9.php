<?php
include 'koneksi.php';
$no_antrian = $_POST['no_antrian'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$merk_motor = $_POST['merk_motor'];
$keluhan = $_POST['keluhan'];

mysqli_query($host, "INSERT INTO service_motor VALUES('$no_antrian','$nama_pelanggan','$merk_motor','$keluhan')") or die(mysqli_error($host));

header("location:Formulir_Servicesmotor.php?pesan=input");
?>