<?php
session_start();

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $pelajar_baru = [
        "nama"=>htmlspecialchars(trim($_POST["nama"]??"")),
        "no_matriks"=>htmlspecialchars(trim($_POST["no_matriks"]??"")),
        "kelas"=>htmlspecialchars(trim($_POST["kelas"]??"")),
        "telefon"=>htmlspecialchars(trim($_POST["telefon"]??""))
    ];

    if(!isset($_SESSION["senarai_biodata"])){
        $_SESSION["senarai_biodata"]=[];
    }

    $_SESSION["senarai_biodata"][]=$pelajar_baru;

    header("Location: papar.php");
    exit;
}else{
    header("Location: index.php");
    exit;
}