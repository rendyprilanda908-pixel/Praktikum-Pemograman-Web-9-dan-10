<!DOCTYPE html>
<html>
<head>
    <title>Input Data Perpustakaan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Perpustakaan Kota Madiun</h1>
        <h2>Input Data Peminjaman</h2>
    </div>
    <br/>
    <a href="Formulir_Perpuskotamadiun.php">Lihat Semua Data</a>
    <br/>
    <h3>Input Data Baru</h3>
    <form action="input_aksi_perpus_modul9.php" method="post">
        <table>
            <tr>
                <td>ID Anggota</td>
                <td><input type="text" name="id_anggota"></td>
            </tr>
            <tr>
                <td>Nama Anggota</td>
                <td><input type="text" name="nama_anggota"></td>
            </tr>
            <tr>
                <td>Judul Buku</td>
                <td><input type="text" name="judul_buku"></td>
            </tr>
            <tr>
                <td>Tanggal Pinjam</td>
                <td><input type="date" name="tgl_pinjam"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>