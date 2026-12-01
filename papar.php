<?php
session_start();

if(isset($_GET["reset"])){
    unset($_SESSION["senarai_biodata"]);
    header("Location:papar.php");
    exit;
}

$senarai=$_SESSION["senarai_biodata"]??[];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Papar Biodata Pelajar</title>
</head>
<body>
    <h2>Senarai Biodata Pelajar</h2>

    <a href="index.php">+ Tambah Biodata Baru</a>
    <?php if (!empty($senarai)):?>
        <a href="papar.php?reset=1" onclick="return confirm('Padam Semua data dalam session?')">Padam Semua Data</a>
    <?php endif;?>
    <br><br>

    <?php if (empty($senarai)):?>
        <p>Tiada data biodata disimpan dalam session buat masa ini.</p>
    <?php else:?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Bil.</th>
                    <th>Nama Pelajar</th>
                    <th>No. Matriks</th>
                    <th>Kelas</th>
                    <th>No. Telefon</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($senarai as $bil=>$p):?>
                    <tr>
                        <td><?=$bil + 1 ?></td>
                        <td><?=$p["nama"]?></td>
                        <td><?=$p["no_matriks"]?></td>
                        <td><?=$p["kelas"]?></td>
                        <td><?=$p["telefon"]?></td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>