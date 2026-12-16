<!DOCTYPE html>
<html>
<head>
    <title>Input Data Service Motor</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Bengkel Service Motor</h1>
        <h2>Input Data Antrian Service</h2>
    </div>
    <br/>
    <a href="Formulir_Servicesmotor.php">Lihat Semua Data</a>
    <br/>
    <h3>Input Data Baru</h3>
    <form action="input_aksi_service_modul9.php" method="post">
        <table>
            <tr>
                <td>No Antrian</td>
                <td><input type="text" name="no_antrian"></td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td><input type="text" name="nama_pelanggan"></td>
            </tr>
            <tr>
                <td>Merk Motor</td>
                <td><input type="text" name="merk_motor"></td>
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