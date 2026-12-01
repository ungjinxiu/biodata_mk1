<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Mengisi Biodata Pelajar</h2>
    <form action="proses.php" method="POST">
        <label>Nama Pelajar:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>No. Matriks:</label><br>
        <input type="text" name="no_matriks" required><br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required><br><br>

        <label>No. Telefon:</label><br>
        <input type="text" name="telefon" required><br><br>

        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="papar.php">Lihat Biodata Tersimpan</a>
</body>
</html>