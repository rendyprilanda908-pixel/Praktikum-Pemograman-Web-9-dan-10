<!DOCTYPE html>
<html>
<head>
    <title>Update Data di Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Update Data di Database dengan PHP</h1>
        <h2>Update data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>

    <a href="index.php">Lihat Semua Data</a>
    <br/>

    <h3>Edit data</h3>
    <?php
    include "koneksi.php";
    $nim = $_GET['nim'];
    $query_mysql = mysqli_query($host, "SELECT * FROM mahasiswa WHERE nim='$nim'") or die(mysqli_error($host));
    while($data = mysqli_fetch_array($query_mysql)){
    ?>
    <form action="update_modul10.php" method="post">
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="text" name="nim" value="<?php echo $data['nim']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat']; ?>"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo $data['kelas']; ?>"></td>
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