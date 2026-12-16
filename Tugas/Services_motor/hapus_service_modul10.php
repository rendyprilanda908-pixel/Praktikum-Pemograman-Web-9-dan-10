<?php
include 'koneksi.php';
$no_antrian = $_GET['no_antrian'];

mysqli_query($host, "DELETE FROM service_motor WHERE no_antrian='$no_antrian'") or die(mysqli_error($host));

header("location:Formulir_Servicesmotor.php?pesan=hapus");
?>