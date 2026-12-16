<?php
include 'koneksi.php';
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

mysqli_query($host, "INSERT INTO mahasiswa VALUES('$nim','$nama','$alamat','$kelas')") or die(mysqli_error($host));

header("location:index.php?pesan=input");
?>