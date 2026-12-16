<?php
include 'koneksi.php';
$id_anggota = $_POST['id_anggota'];
$nama_anggota = $_POST['nama_anggota'];
$judul_buku = $_POST['judul_buku'];
$tgl_pinjam = $_POST['tgl_pinjam'];

mysqli_query($host, "INSERT INTO perpus_kota_madiun VALUES('$id_anggota','$nama_anggota','$judul_buku','$tgl_pinjam')") or die(mysqli_error($host));

header("location:Formulir_Perpuskotamadiun.php?pesan=input");
?>