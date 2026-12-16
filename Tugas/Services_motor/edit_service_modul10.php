<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Service Motor</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Bengkel Service Motor</h1>
        <h2>Update Data Antrian Service</h2>
    </div>
    <br/>
    <a href="Formulir_Servicesmotor.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit Data</h3>
    <?php
    include "koneksi.php";
    $no_antrian = $_GET['no_antrian'];
    $query = mysqli_query($host, "SELECT * FROM service_motor WHERE no_antrian='$no_antrian'") or die(mysqli_error($host));
    while($data = mysqli_fetch_array($query)){
    ?>
    <form action="update_service_modul10.php" method="post">
        <table>
            <tr>
                <td>No Antrian</td>
                <td><input type="text" name="no_antrian" value="<?php echo $data['no_antrian']; ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td><input type="text" name="nama_pelanggan" value="<?php echo $data['nama_pelanggan']; ?>"></td>
            </tr>
            <tr>
                <td>Merk Motor</td>
                <td><input type="text" name="merk_motor" value="<?php echo $data['merk_motor']; ?>"></td>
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