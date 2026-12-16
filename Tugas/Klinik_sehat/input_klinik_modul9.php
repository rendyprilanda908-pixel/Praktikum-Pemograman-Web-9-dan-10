<!DOCTYPE html>
<html>
<head>
    <title>Input Data Klinik Sehat</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Klinik Sehat</h1>
        <h2>Input Data Pasien</h2>
    </div>
    <br/>
    <a href="Formulir_kliniksehat.php">Lihat Semua Data</a>
    <br/>
    <h3>Input Data Baru</h3>
    <form action="input_aksi_klinik_modul9.php" method="post">
        <table>
            <tr>
                <td>ID Pasien</td>
                <td><input type="text" name="id_pasien"></td>
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td><input type="text" name="nama_pasien"></td>
            </tr>
            <tr>
                <td>Poli</td>
                <td><input type="text" name="poli"></td>
            </tr>
            <tr>
                <td>Keluhan</td>
                <td><input type="text" name="keluhan"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>