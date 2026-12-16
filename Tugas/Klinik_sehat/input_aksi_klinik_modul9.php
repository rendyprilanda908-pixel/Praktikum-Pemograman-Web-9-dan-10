<?php
include 'koneksi.php';
$id_pasien = $_POST['id_pasien'];
$nama_pasien = $_POST['nama_pasien'];
$poli = $_POST['poli'];
$keluhan = $_POST['keluhan'];

mysqli_query($host, "INSERT INTO klinik_sehat VALUES('$id_pasien','$nama_pasien','$poli','$keluhan')") or die(mysqli_error($host));

header("location:Formulir_kliniksehat.php?pesan=input");
?>