<!DOCTYPE html>
<html>
<head>
    <title>Data Perpustakaan Kota Madiun</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Perpustakaan Kota Madiun</h1>
        <h2>Data Peminjaman Buku</h2>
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
    <a class="tombol" href="input_perpus_modul9.php">+ Tambah Data Baru</a>

    <h3>Daftar Peminjam</h3>
    <table border="1" class="table">
        <tr>
            <th>ID Anggota</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Opsi</th>
        </tr>
        <?php
        include "koneksi.php";
        $query = mysqli_query($host, "SELECT * FROM perpus_kota_madiun") or die(mysqli_error($host));
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $data['id_anggota']; ?></td>
            <td><?php echo $data['nama_anggota']; ?></td>
            <td><?php echo $data['judul_buku']; ?></td>
            <td><?php echo $data['tgl_pinjam']; ?></td>
            <td>
                <a class="edit" href="edit_perpus_modul10.php?id_anggota=<?php echo $data['id_anggota']; ?>">Edit</a> |
                <a class="hapus" href="hapus_perpus_modul10.php?id_anggota=<?php echo $data['id_anggota']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>