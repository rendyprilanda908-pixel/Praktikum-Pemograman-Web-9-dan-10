<?php
include 'koneksi.php';
$id_anggota = $_POST['id_anggota'];
$nama_anggota = $_POST['nama_anggota'];
$judul_buku = $_POST['judul_buku'];
$tgl_pinjam = $_POST['tgl_pinjam'];

mysqli_query($host, "UPDATE perpus_kota_madiun SET nama_anggota='$nama_anggota', judul_buku='$judul_buku', tgl_pinjam='$tgl_pinjam' WHERE id_anggota='$id_anggota'") or die(mysqli_error($host));

header("location:Formulir_Perpuskotamadiun.php?pesan=update");
?>