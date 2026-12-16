<?php
include 'koneksi.php';
$id_pasien = $_GET['id_pasien'];

mysqli_query($host, "DELETE FROM klinik_sehat WHERE id_pasien='$id_pasien'") or die(mysqli_error($host));

header("location:Formulir_kliniksehat.php?pesan=hapus");
?>