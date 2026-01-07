<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit();
}

require_once "../config.php";


if (isset($_POST['simpan'])) {
    $noProker   = htmlspecialchars($_POST['noProker']);
    $tgl        = htmlspecialchars($_POST['tgl']);
    $nba        = htmlspecialchars($_POST['nba']);
    $bidang     = htmlspecialchars($_POST['bidang']);
    $sum        = htmlspecialchars($_POST['sum']);
    $min        = htmlspecialchars($_POST['min']);
    $max        = htmlspecialchars($_POST['max']);
    $avg        = htmlspecialchars($_POST['avg']);


    #kalo dananya dibawah 30 juta acc, dan jika rata rata di bawah 40 juta acc, min dan avg di atas itu, lapor
    if ($min < 30000000 or $avg < 40000000) {
        $hasilAkhir = "ACC";
    } else {
        $hasilAkhir = "HARAP MELAPOR";
    }

    $program = $_POST['program'];
    $bidg = $_POST['bidg'];
    $rapbs = $_POST['rapbs'];

    mysqli_query($koneksi, "INSERT INTO tbl_proker VALUES('$noProker', '$tgl', '$nba', '$bidang', $sum, $min, $max, $avg, '$hasilAkhir')");

    foreach($program as $key => $prgm) {
        mysqli_query($koneksi, "INSERT INTO tbl_rapbs_proker VALUES(null, '$noProker', '$prgm', '$bidg[$key]', $rapbs[$key])");
    }

    header("location:nilai-proker.php?msg=$hasilAkhir&nba=$nba");
    return;
}

?>