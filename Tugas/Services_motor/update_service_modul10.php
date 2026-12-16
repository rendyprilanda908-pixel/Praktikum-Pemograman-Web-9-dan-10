<?php
include 'koneksi.php';
$no_antrian = $_POST['no_antrian'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$merk_motor = $_POST['merk_motor'];
$keluhan = $_POST['keluhan'];

mysqli_query($host, "UPDATE service_motor SET nama_pelanggan='$nama_pelanggan', merk_motor='$merk_motor', keluhan='$keluhan' WHERE no_antrian='$no_antrian'") or die(mysqli_error($host));

header("location:Formulir_Servicesmotor.php?pesan=update");
?>