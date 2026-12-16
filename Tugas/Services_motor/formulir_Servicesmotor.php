<!DOCTYPE html>
<html>
<head>
    <title>Data Service Motor</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Bengkel Service Motor</h1>
        <h2>Data Antrian Service</h2>
    </div>
    <br/>

    <?php
    if(isset($_GET['pesan'])){
        $pesan = $_GET['pesan'];
        if($pesan == "input"){
            echo "Data berhasil di input.";
        }else if($pesan == "update"){
            echo "Data berhasil di update.";
        }else if($pesan == "hapus"){
            echo "Data berhasil di hapus.";
        }
    }
    ?>
    <br/>
    <a class="tombol" href="input_service_modul9.php">+ Tambah Data Baru</a>

    <h3>Daftar Pelanggan</h3>
    <table border="1" class="table">
        <tr>
            <th>No Antrian</th>
            <th>Nama Pelanggan</th>
            <th>Merk Motor</th>
            <th>Keluhan</th>
            <th>Opsi</th>
        </tr>
        <?php
        include "koneksi.php";
        $query = mysqli_query($host, "SELECT * FROM service_motor") or die(mysqli_error($host));
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $data['no_antrian']; ?></td>
            <td><?php echo $data['nama_pelanggan']; ?></td>
            <td><?php echo $data['merk_motor']; ?></td>
            <td><?php echo $data['keluhan']; ?></td>
            <td>
                <a class="edit" href="edit_service_modul10.php?no_antrian=<?php echo $data['no_antrian']; ?>">Edit</a> |
                <a class="hapus" href="hapus_service_modul10.php?no_antrian=<?php echo $data['no_antrian']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>