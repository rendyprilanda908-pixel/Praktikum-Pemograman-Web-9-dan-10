<?php
include 'koneksi.php';
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

mysqli_query($host, "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', kelas='$kelas' WHERE nim='$nim'") or die(mysqli_error($host));

header("location:index.php?pesan=update");
?>