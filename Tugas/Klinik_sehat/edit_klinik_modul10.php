<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Klinik Sehat</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Klinik Sehat</h1>
        <h2>Update Data Pasien</h2>
    </div>
    <br/>
    <a href="Formulir_kliniksehat.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit Data</h3>
    <?php
    include "koneksi.php";
    $id_pasien = $_GET['id_pasien'];
    $query = mysqli_query($host, "SELECT * FROM klinik_sehat WHERE id_pasien='$id_pasien'") or die(mysqli_error($host));
    while($data = mysqli_fetch_array($query)){
    ?>
    <form action="update_klinik_modul10.php" method="post">
        <table>
            <tr>
                <td>ID Pasien</td>
                <td><input type="text" name="id_pasien" value="<?php echo $data['id_pasien']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td><input type="text" name="nama_pasien" value="<?php echo $data['nama_pasien']; ?>"></td>
            </tr>
            <tr>
                <td>Poli</td>
                <td><input type="text" name="poli" value="<?php echo $data['poli']; ?>"></td>
            </tr>
            <tr>
                <td>Keluhan</td>
                <td><input type="text" name="keluhan" value="<?php echo $data['keluhan']; ?>"></td>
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