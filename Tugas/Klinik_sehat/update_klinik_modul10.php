<?php
include 'koneksi.php';
$id_pasien = $_POST['id_pasien'];
$nama_pasien = $_POST['nama_pasien'];
$poli = $_POST['poli'];
$keluhan = $_POST['keluhan'];

mysqli_query($host, "UPDATE klinik_sehat SET nama_pasien='$nama_pasien', poli='$poli', keluhan='$keluhan' WHERE id_pasien='$id_pasien'") or die(mysqli_error($host));

header("location:Formulir_kliniksehat.php?pesan=update");
?>