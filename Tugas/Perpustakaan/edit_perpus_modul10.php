<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Perpustakaan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Perpustakaan Kota Madiun</h1>
        <h2>Update Data Peminjaman</h2>
    </div>
    <br/>
    <a href="Formulir_Perpuskotamadiun.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit Data</h3>
    <?php
    include "koneksi.php";
    $id_anggota = $_GET['id_anggota'];
    $query = mysqli_query($host, "SELECT * FROM perpus_kota_madiun WHERE id_anggota='$id_anggota'") or die(mysqli_error($host));
    while($data = mysqli_fetch_array($query)){
    ?>
    <form action="update_perpus_modul10.php" method="post">
        <table>
            <tr>
                <td>ID Anggota</td>
                <td><input type="text" name="id_anggota" value="<?php echo $data['id_anggota']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama Anggota</td>
                <td><input type="text" name="nama_anggota" value="<?php echo $data['nama_anggota']; ?>"></td>
            </tr>
            <tr>
                <td>Judul Buku</td>
                <td><input type="text" name="judul_buku" value="<?php echo $data['judul_buku']; ?>"></td>
            </tr>
            <tr>
                <td>Tanggal Pinjam</td>
                <td><input type="date" name="tgl_pinjam" value="<?php echo $data['tgl_pinjam']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
    <?php } ?>
</body>
</html>