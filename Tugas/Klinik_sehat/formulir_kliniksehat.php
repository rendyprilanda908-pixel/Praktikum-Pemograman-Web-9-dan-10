<!DOCTYPE html>
<html>
<head>
    <title>Data Klinik Sehat</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Klinik Sehat</h1>
        <h2>Data Pendaftaran Pasien</h2>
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
    <a class="tombol" href="input_klinik_modul9.php">+ Tambah Data Baru</a>

    <h3>Daftar Pasien</h3>
    <table border="1" class="table">
        <tr>
            <th>ID Pasien</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Keluhan</th>
            <th>Opsi</th>
        </tr>
        <?php
        include "koneksi.php";
        $query = mysqli_query($host, "SELECT * FROM klinik_sehat") or die(mysqli_error($host));
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $data['id_pasien']; ?></td>
            <td><?php echo $data['nama_pasien']; ?></td>
            <td><?php echo $data['poli']; ?></td>
            <td><?php echo $data['keluhan']; ?></td>
            <td>
                <a class="edit" href="edit_klinik_modul10.php?id_pasien=<?php echo $data['id_pasien']; ?>">Edit</a> |
                <a class="hapus" href="hapus_klinik_modul10.php?id_pasien=<?php echo $data['id_pasien']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>