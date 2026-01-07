<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit();
}

require_once "../config.php";

if (isset($_POST['simpan'])) {
    $proker = htmlspecialchars($_POST['proker']);
    $bidang = $_POST['bidang'];
    $kabid = $_POST['kabid'];

    $cekProker = mysqli_query($koneksi, "SELECT * FROM tbl_bidang WHERE proker = '$proker'");
    if (mysqli_num_rows($cekProker) > 0) {
        header("location:bidang.php?msg=cancel");
        return;
    }

    mysqli_query($koneksi, "INSERT INTO tbl_bidang VALUES (null, '$proker', '$bidang', '$kabid')");
    header("location: bidang.php?msg=added");
    return;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $proker = htmlspecialchars($_POST['proker']);
    $bidang = $_POST['bidang'];
    $kabid = $_POST['kabid'];

    $queryProker = mysqli_query($koneksi, "SELECT * FROM tbl_bidang WHERE id = $id");
    $data = mysqli_fetch_array($queryProker);
    $curProker = $data['proker'];

    $cekProker = mysqli_query($koneksi, "SELECT * from tbl_bidang WHERE proker = '$proker'");

    if ($proker !== $curProker) {
        if (mysqli_num_rows($cekProker) > 0) {
            header("location:bidang.php?msg=cancelupdate");
            return;
        }
    }

    mysqli_query($koneksi, "UPDATE tbl_bidang SET proker = '$proker', bidang = '$bidang', kabid = '$kabid' WHERE id = $id");

    header("location:bidang.php?msg=updated");
    return;
}

?>