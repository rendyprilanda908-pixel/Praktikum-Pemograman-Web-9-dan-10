<?php
include 'koneksi.php';
$id_anggota = $_GET['id_anggota'];

mysqli_query($host, "DELETE FROM perpus_kota_madiun WHERE id_anggota='$id_anggota'") or die(mysqli_error($host));

header("location:Formulir_Perpuskotamadiun.php?pesan=hapus");
?>